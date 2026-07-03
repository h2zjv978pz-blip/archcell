<?php

namespace App\Repositories;

use App\Helpers\Utils;
use App\Models\StorageItem;
use App\Traits\ImageHandler;
use Illuminate\Support\Facades\DB;

class ProjectRepository
{
    use ImageHandler;

    public function findProject($id)
    {
        return StorageItem::ofType('projects')
            ->whereId($id)
            ->first();
    }

    public function getProjects($request = null)
    {
        $projects = StorageItem::ofType('projects');

        if (!empty($request->project_category_id)) {
            $projects->where('parent_id', $request->project_category_id);
        }

        if (!empty($request->search)) {
            $projects->where(function ($query) use ($request) {
                $query->whereRaw("JSON_EXTRACT(props, '$.name') COLLATE utf8mb4_general_ci LIKE ?", "%{$request->search}%")
                    ->orWhereHas('parent', function ($q) use ($request) {
                        $q->whereRaw("JSON_EXTRACT(props, '$.name') COLLATE utf8mb4_general_ci LIKE ?", "%{$request->search}%");
                    });
            });
        }

        return $projects->orderByDesc('sort')
        ->with('parent')
        ->get();
    }

    public function storeProject($request)
    {
        $project = $this->createStorageItem('projects');
        $project->parent_id = $request->category;

        $feature_image = $this->saveImage($request, 'feature_image', "proj_fi");

        if (!empty($request->file('gallery_images'))) {
            $gallery_images = [];

            foreach ($request->gallery_images_sort_orders as $sl) {
                $gallery_images[] = $this->saveImage($request, null, 'proj_gi', $request->file('gallery_images')[$sl]);
            }
        }
        elseif (!empty($request->youtube_url)) {
            $video = Utils::extractYouTubeId(trim($request->youtube_url));
        }
        elseif (!empty($request->file('video'))) {
            $video = $this->saveVideo($request, 'video', 'proj_vid');
        }

        if (!empty($request->file('arch_images'))) {
            $arch_images = [];

            foreach ($request->file('arch_images') as $sl) {
                $arch_images[] = $this->saveImage($request, null, 'proj_ai', $sl);
            }
        }

        $project->setProps([
            'name'              => $request->name,
            'name_bn'           => $request->name_bn ?? null,
            'category'          => intval($request->category),
            'type'              => $request->type,
            'client'            => $request->client,
            'location'          => $request->location,
            'location_bn'       => $request->location_bn ?? null,
            'time'              => $request->time,
            'description'       => $request->description,
            'description_bn'    => $request->description_bn ?? null,
            'feature_image'     => $feature_image ?? null,
            'gallery_images'    => $gallery_images ?? null,
            'arch_images'       => $arch_images ?? null,
            'video'             => $video ?? null,
        ]);
        $project->save();
    }

    public function updateProject($id, $request)
    {
        $project = $this->findProject($id);
        $project->parent_id = $request->category;

        if ($project->prop('gallery_images')) {
            $curr_gallery_images = $request->curr_gallery_images ?? [];
            $discarded_gallery_images = array_diff($project->prop('gallery_images'), $curr_gallery_images); //dd($discarded_gallery_images);

            foreach ($discarded_gallery_images as $discarded_gallery_image) {
                $this->deleteImageIfExists($discarded_gallery_image);
            }
        }

        if (!empty($request->file('new_gallery_images'))) {
            $new_gallery_images = $this->saveBatchImages($request, 'new_gallery_images', 'proj_gi');
        }
        elseif (!empty($request->youtube_url)) {
            $video = Utils::extractYouTubeId(trim($request->youtube_url));
        }
        elseif (!empty($request->file('video'))) {
            $old_video = $project->prop('video');
            $video = $this->saveVideo($request, 'video', 'proj_vid');
        }

        $gallery_images = array_merge($curr_gallery_images ?? [], $new_gallery_images ?? []);

        if ($project->prop('arch_images')) {
            $curr_arch_images = $request->curr_arch_images ?? [];
            $discarded_arch_images = array_diff($project->prop('arch_images'), $curr_arch_images);

            foreach ($discarded_arch_images as $discarded_arch_image) {
                $this->deleteImageIfExists($discarded_arch_image);
            }
        }

        if (!empty($request->file('new_arch_images'))) {
            $new_arch_images = $this->saveBatchImages($request, 'new_arch_images', 'proj_ai');
        }

        $arch_images = array_merge($curr_arch_images ?? [], $new_arch_images ?? []);

        if (!empty($request->file('feature_image'))) {
            $feature_image = $this->saveImage($request, 'feature_image', "proj_fi");
            $this->deleteImageIfExists($project->prop('feature_image'));
        }

        $project->setProps([
            'name'              => $request->name,
            'name_bn'           => $request->name_bn ?? null,
            'category'          => intval($request->category),
            'client'            => $request->client,
            'location'          => $request->location,
            'location_bn'       => $request->location_bn ?? null,
            'time'              => $request->time,
            'description'       => $request->description,
            'description_bn'    => $request->description_bn ?? null,
            'feature_image'     => $feature_image ?? $project->prop('feature_image'),
            'gallery_images'    => $gallery_images,
            'arch_images'       => $arch_images,
            'video'             => $video ?? $project->prop('video'),
        ]);
        $project->save();

        if (!empty($old_video)) {
            $this->deleteVideoIfExists($old_video);
        }
    }

    public function replaceProjectVideo($id, $request)
    {
        $project = $this->findProject($id);

        if (!empty($project) && !empty($request->file('video'))) {
            $old_video = $project->prop('video');
            $video = $this->saveVideo($request, 'video', 'proj_vid');

            $project->setProps(['video' => $video]);
            $project->save();

            $this->deleteVideoIfExists($old_video);
        }
    }

    public function deleteProject($id)
    {
        $project = $this->findProject($id);

        if (!empty($project)) {
            $this->deleteImageIfExists($project->prop('feature_image'));

            if (!empty($project->prop('gallery_images'))) {
                foreach ($project->prop('gallery_images') as $gallery_image) {
                    $this->deleteImageIfExists($gallery_image);
                }
            }

            if (!empty($project->prop('arch_images'))) {
                foreach ($project->prop('arch_images') as $arch_image) {
                    $this->deleteImageIfExists($arch_image);
                }
            }

            if (!empty($project->prop('video'))) {
                $this->deleteVideoIfExists($project->prop('video'));
            }

            $project->delete();
        }
    }

    private function createStorageItem($type)
    {
        $si = new StorageItem();
        $si->type = $type;

        return $si;
    }

    public function getVideoProjects()
    {
        return StorageItem::ofType('projects')
            ->whereNotNull('props->video')
            ->orderByDesc('sort')
            ->get()
            ->filter(function ($project) {
                return !Utils::isYouTubeVideo($project->prop('video'));
            })
            ->mapWithKeys(function ($project) {
                return [$project->id => $project->prop('name')];
            });
    }

    public function getFeaturedVideoProject()
    {
        return StorageItem::ofType('projects')
            ->whereNotNull('props->video')
            ->orderByDesc('sort')
            ->get()
            ->first(function ($project) {
                return !Utils::isYouTubeVideo($project->prop('video'));
            });
    }

    public function sortProjects($request)
    {
        $count = count($request->sort_orders);

        foreach ($request->sort_orders as $i => $project_id) {
            $project = $this->findProject($project_id);
            $project->sort = $count - $i;
            $project->save();
        }
    }
}
