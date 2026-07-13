<?php

namespace App\Repositories;

use App\Models\StorageItem;
use App\Traits\ImageHandler;

class GalleryRepository
{
    use ImageHandler;

    public function findGalleryCategory($id)
    {
        return StorageItem::ofType('gallery_categories')
            ->whereId($id)
            ->first();
    }

    public function getGalleryCategories()
    {
        return StorageItem::ofType('gallery_categories')
            ->orderByRaw("JSON_UNQUOTE(JSON_EXTRACT(props, '$.name'))")
            ->withCount('children')
            ->get();
    }

    public function listGalleryCategories()
    {
        return StorageItem::ofType('gallery_categories')
            ->selectRaw("JSON_UNQUOTE(JSON_EXTRACT(props, '$.name')) as name, id")
            ->orderByRaw('name')
            ->pluck('name', 'id');
    }

    public function storeGalleryCategory($request)
    {
        $gc = new StorageItem();
        $gc->type = 'gallery_categories';
        $gc->setProps([
            'name'      => $request->name,
            'name_bn'   => $request->name_bn ?? null,
        ]);
        $gc->save();
    }

    public function updateGalleryCategory($id, $request)
    {
        $gc = $this->findGalleryCategory($id);
        $gc->setProps([
            'name'      => $request->name ?? $gc->prop('name'),
            'name_bn'   => $request->name_bn ?? null,
        ]);
        $gc->save();
    }

    public function deleteGalleryCategory($id)
    {
        $gc = $this->findGalleryCategory($id);

        if (!empty($gc)) {
            $gc->delete();
        }
    }

    public function findGalleryPhoto($id)
    {
        return StorageItem::ofType('gallery_photos')
            ->whereId($id)
            ->first();
    }

    public function getGalleryPhotos()
    {
        return StorageItem::ofType('gallery_photos')
            ->orderByDesc('sort')
            ->with('parent')
            ->get();
    }

    public function storeGalleryPhoto($request)
    {
        if (!empty($request->file('image'))) {
            $image = $this->saveImage($request, 'image', 'gallery');
        }

        $photo = new StorageItem();
        $photo->type = 'gallery_photos';
        $photo->parent_id = $request->category ?: null;
        $photo->setProps([
            'title'     => $request->title,
            'title_bn'  => $request->title_bn ?? null,
            'image'     => $image ?? null,
        ]);
        $photo->save();
    }

    public function storeGalleryPhotosBatch($request)
    {
        if (empty($request->file('images'))) {
            return;
        }

        $titlePrefix = trim($request->title_prefix ?? '');

        foreach ($request->file('images') as $i => $file) {
            $image = $this->saveImage($request, null, 'gallery', $file);

            $title = $titlePrefix !== ''
                ? ($titlePrefix . ' ' . ($i + 1))
                : \Illuminate\Support\Str::of($file->getClientOriginalName())
                    ->beforeLast('.')
                    ->replace(['-', '_'], ' ')
                    ->title();

            $photo = new StorageItem();
            $photo->type = 'gallery_photos';
            $photo->parent_id = $request->category ?: null;
            $photo->setProps([
                'title'     => (string) $title,
                'title_bn'  => null,
                'image'     => $image,
            ]);
            $photo->save();
        }
    }

    public function updateGalleryPhoto($id, $request)
    {
        $photo = $this->findGalleryPhoto($id);
        $photo->parent_id = $request->category ?: null;

        if (!empty($request->file('image'))) {
            $image = $this->saveImage($request, 'image', 'gallery');
            $this->deleteImageIfExists($photo->prop('image'));
        }

        $photo->setProps([
            'title'     => $request->title,
            'title_bn'  => $request->title_bn ?? null,
            'image'     => $image ?? $photo->prop('image', null),
        ]);
        $photo->save();
    }

    public function deleteGalleryPhoto($id)
    {
        $photo = $this->findGalleryPhoto($id);

        if (!empty($photo)) {
            $this->deleteImageIfExists($photo->prop('image'));
            $photo->delete();
        }
    }
}
