<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Services\ImageUploader;
use App\Services\UploadException;

/** Shared list / create / edit / delete flow for content that has at most one image. */
abstract class ContentController extends Controller
{
    protected string $layout = 'admin';

    /** @var class-string<\App\Core\Model> */
    protected string $model;
    protected string $path;      // "categories"
    protected string $singular;  // "category"
    protected int $imageSize = 1600; // longest side kept, in pixels

    /** @return array<string,mixed> */
    abstract protected function validated(Validator $v, ?array $row): array;

    /** @return list<array<string,mixed>> */
    abstract protected function rows(): array;

    public function index(): void
    {
        $this->view("admin/{$this->path}/index", ['title' => t(ucfirst($this->path)), 'rows' => $this->rows()]);
    }

    public function create(): void
    {
        $this->view("admin/{$this->path}/form", ['title' => t("New {$this->singular}"), 'row' => null]);
    }

    public function edit(int $id): void
    {
        $row = $this->findOr404($this->model::find($id));
        $this->view("admin/{$this->path}/form", ['title' => t("Edit {$this->singular}"), 'row' => $row]);
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function update(int $id): void
    {
        $this->save($this->findOr404($this->model::find($id)));
    }

    public function destroy(int $id): void
    {
        $row = $this->findOr404($this->model::find($id));
        $this->model::delete($id);
        ImageUploader::delete($row['image']);
        Session::flash('success', t(ucfirst($this->singular) . ' deleted.'));
        self::redirect("/admin/{$this->path}");
    }

    private function save(?array $row): void
    {
        $formUrl = "/admin/{$this->path}/" . ($row['id'] ?? 'new');
        $v = new Validator($_POST);
        $data = $this->validated($v, $row) + ['translations' => $this->translationsFrom($v, $this->model::TRANSLATABLE)];
        $uploaded = null;
        if ($v->passes()) {
            try {
                $uploaded = ImageUploader::storeAll(array_slice(ImageUploader::files('image'), 0, 1), $this->imageSize)[0] ?? null;
            } catch (UploadException $e) {
                $v->fail('image', $e->getMessage());
            }
        }
        if (!$v->passes()) {
            $this->backWithErrors($formUrl, $v);
        }
        if ($uploaded) {
            $data['image'] = $uploaded;
        } elseif (isset($_POST['remove_image'])) {
            $data['image'] = null;
        }
        try {
            \App\Core\Database::transaction(function () use ($row, $data): void {
                $row ? $this->model::update((int) $row['id'], $data) : $id = $this->model::create($data);
                $this->saved($id ?? (int) $row['id']);
            });
        } catch (\Throwable $e) {
            ImageUploader::delete($uploaded);
            throw $e;
        }
        if ($row && array_key_exists('image', $data)) {
            ImageUploader::delete($row['image']);
        }
        Session::flash('success', t(ucfirst($this->singular) . ' saved.'));
        self::redirect("/admin/{$this->path}");
    }

    /** Anything stored outside the row itself. */
    protected function saved(int $id): void
    {
    }

    protected function link(Validator $v, string $key): string
    {
        $link = $v->text($key, t('the link'), 255, false);
        if ($link !== '' && !preg_match('#^(https?://|/(?!/))#i', $link)) {
            $v->fail($key, t('Start with / for a page of this shop (like /shop) or https:// for another site.'));
        }
        return $link;
    }
}
