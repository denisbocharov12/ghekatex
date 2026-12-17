<?php

namespace App\Console\Commands;

use App\Models\Certificate;
use App\Models\Fabric;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\MediaAlbum;
use App\Models\Office;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;

/**
 * Съёмка на фабрике вместо демонстрационных фотографий.
 *
 * Исходники весят по 8–17 МБ и в репозиторий не кладутся: команда забирает
 * их из каталога со съёмкой, уменьшает до веба и раскладывает по записям
 * согласно `database/factory-photos.php`. Готовые кадры остаются в
 * `public/media/factory`, поэтому повторный прогон не требует исходников.
 */
class ImportFactoryPhotos extends Command
{
    protected $signature = 'media:factory
        {source? : Каталог с цветной съёмкой; без него берутся уже подготовленные кадры}
        {--bw= : Каталог с чёрно-белой съёмкой}
        {--width=3200 : Длинная сторона подготовленного кадра}
        {--quality=92 : Качество JPEG}';

    protected $description = 'Разложить фотографии с фабрики по записям сайта';

    private string $ready;

    /** @var array<string, string> */
    private array $prepared = [];

    public function handle(): int
    {
        $this->ready = public_path('media/factory');

        if (! is_dir($this->ready) && ! mkdir($this->ready, 0777, true) && ! is_dir($this->ready)) {
            $this->error('Не удалось создать '.$this->ready);

            return self::FAILURE;
        }

        $map = require database_path('factory-photos.php');
        $source = $this->argument('source');

        $this->prepare($map, $source);
        $this->attachAll($map);
        $this->menuPreviews($map['menu'] ?? []);

        $this->info('Готово: подготовлено кадров — '.count($this->prepared));

        return self::SUCCESS;
    }

    /**
     * Уменьшает все кадры из карты один раз.
     *
     * @param  array<string, mixed>  $map
     */
    private function prepare(array $map, ?string $source): void
    {
        $names = [];

        array_walk_recursive($map, function ($value) use (&$names): void {
            if (is_string($value)) {
                $names[$value] = true;
            }
        });

        $width = (int) $this->option('width');
        $bw = $this->option('bw');
        $bar = $this->output->createProgressBar(count($names));

        foreach (array_keys($names) as $reference) {
            // `bw:` отправляет за кадром в чёрно-белую серию
            $monochrome = str_starts_with($reference, 'bw:');
            $name = $monochrome ? substr($reference, 3) : $reference;
            $directory = $monochrome ? $bw : $source;

            $target = $this->ready.'/'.($monochrome ? 'bw-' : '').$name.'.jpg';

            if (is_file($target)) {
                $this->prepared[$reference] = $target;
                $bar->advance();

                continue;
            }

            if ($directory === null) {
                $bar->advance();

                continue;
            }

            $original = rtrim($directory, '/\\').'/'.$name.'.jpg';

            if (! is_file($original)) {
                $this->warn(' нет исходника: '.$reference);
                $bar->advance();

                continue;
            }

            if ($this->resize($original, $target, $width)) {
                $this->prepared[$reference] = $target;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
    }

    /** Уменьшает кадр по длинной стороне, сохраняя пропорции. */
    private function resize(string $from, string $to, int $longest): bool
    {
        $image = @imagecreatefromjpeg($from);

        if ($image === false) {
            $this->warn(' не читается: '.basename($from));

            return false;
        }

        $sw = imagesx($image);
        $sh = imagesy($image);
        $scale = min(1, $longest / max($sw, $sh));

        $dw = (int) round($sw * $scale);
        $dh = (int) round($sh * $scale);

        $canvas = imagecreatetruecolor($dw, $dh);
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $dw, $dh, $sw, $sh);
        imagejpeg($canvas, $to, (int) $this->option('quality'));

        imagedestroy($canvas);
        imagedestroy($image);

        return true;
    }

    /** @param array<string, mixed> $map */
    private function attachAll(array $map): void
    {
        $this->bySlug(ProductCategory::class, $map['categories'] ?? [], 'cover');
        $this->bySlug(Product::class, $map['products'] ?? [], 'cover');
        $this->bySlug(Service::class, $map['services'] ?? [], 'cover');
        $this->bySlug(Facility::class, $map['facilities'] ?? [], 'cover');
        $this->bySlug(Fabric::class, $map['fabrics'] ?? [], 'swatch');
        $this->bySlug(Post::class, $map['posts'] ?? [], 'cover');
        $this->bySlug(Page::class, $map['pages'] ?? [], 'cover');

        $this->galleries($map['product_galleries'] ?? []);
        $this->albums($map['albums'] ?? []);
        $this->offices($map['offices'] ?? []);
        $this->ordered(HeroSlide::class, $map['slides'] ?? [], 'image');
        $this->ordered(Certificate::class, $map['certificates'] ?? [], 'image');
        $this->ogImage($map['og_image'] ?? null);
    }

    /**
     * @param  class-string<Model>  $model
     * @param  array<string, string>  $pairs
     */
    private function bySlug(string $model, array $pairs, string $collection): void
    {
        foreach ($pairs as $slug => $name) {
            $record = $model::query()->where('slug', $slug)->first();

            if ($record === null) {
                $this->warn('нет записи '.class_basename($model).' «'.$slug.'»');

                continue;
            }

            $this->attach($record, $collection, $name);
        }
    }

    /** @param array<string, array<int, string>> $pairs */
    private function galleries(array $pairs): void
    {
        foreach ($pairs as $slug => $names) {
            $product = Product::query()->where('slug', $slug)->first();

            if ($product === null) {
                continue;
            }

            $product->clearMediaCollection('gallery');

            foreach ($names as $name) {
                $this->attach($product, 'gallery', $name, clear: false);
            }
        }
    }

    /** @param array<string, array<int, string>> $pairs */
    private function albums(array $pairs): void
    {
        foreach ($pairs as $slug => $names) {
            $album = MediaAlbum::query()->where('slug', $slug)->with('items')->first();

            if ($album === null) {
                continue;
            }

            foreach ($album->items()->orderBy('sort_order')->get() as $index => $item) {
                if (isset($names[$index])) {
                    $this->attach($item, 'file', $names[$index]);
                }
            }
        }
    }

    /** @param array<string, string> $pairs */
    private function offices(array $pairs): void
    {
        foreach ($pairs as $type => $name) {
            foreach (Office::query()->get() as $office) {
                if ($office->type->value === $type) {
                    $this->attach($office, 'photo', $name);
                }
            }
        }
    }

    /**
     * @param  class-string<Model>  $model
     * @param  array<int, string>  $names
     */
    private function ordered(string $model, array $names, string $collection): void
    {
        $records = $model::query()->orderBy('sort_order')->get();

        foreach ($records as $index => $record) {
            if (isset($names[$index])) {
                $this->attach($record, $collection, $names[$index]);
            }
        }
    }

    private function ogImage(?string $name): void
    {
        if ($name === null) {
            return;
        }

        $setting = Setting::query()->where('key', 'seo_default_og_image')->first();

        if ($setting === null) {
            return;
        }

        $this->attach($setting, 'file', $name);
        $setting->update(['value' => ['value' => $setting->getFirstMediaUrl('file')]]);
    }

    /** Кадры разделов для полноэкранного меню лежат отдельными файлами. */
    private function menuPreviews(array $pairs): void
    {
        foreach ($pairs as $slot => $name) {
            if (! isset($this->prepared[$name])) {
                continue;
            }

            copy($this->prepared[$name], public_path('media/preview/'.$slot.'.jpg'));
        }
    }

    private function attach(Model $record, string $collection, string $name, bool $clear = true): void
    {
        if (! $record instanceof HasMedia || ! isset($this->prepared[$name])) {
            return;
        }

        if ($clear) {
            $record->clearMediaCollection($collection);
        }

        $record->addMedia($this->prepared[$name])->preservingOriginal()->toMediaCollection($collection);
    }
}
