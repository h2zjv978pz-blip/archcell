<?php

namespace App\Repositories;

use App\Models\StorageItem;
use App\Traits\ImageHandler;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class StorageItemRepository
{
    use ImageHandler;

    public function findProjectCategory($id)
    {
        return StorageItem::ofType('project_category')
            ->whereId($id)
            ->first();
    }

    public function getProjectCategories()
    {
        return StorageItem::ofType('project_category')
            ->orderByRaw("JSON_UNQUOTE(JSON_EXTRACT(props, '$.name'))")
            ->get();
    }

    public function findProject($id)
    {
        return StorageItem::ofType('project')
            ->whereId($id)
            ->first();
    }

    public function getProjects($request)
    {
        $projects = StorageItem::ofType('project');

        if (!empty($request->project_category)) {
            $projects->where('parent_id', $request->project_category);
        }

        return $projects->get();
    }

    public function findHomeSlide($id)
    {
        return StorageItem::ofType('home_slides')
            ->whereId($id)
            ->first();
    }

    public function getHomeSlides()
    {
        return StorageItem::ofType('home_slides')
            ->get();
    }

    public function storeHomeSlide($request)
    {
        $imageName = $this->saveImage($request, 'slide_image', 'home_slide');

        $hs = new StorageItem();
        $hs->type = 'home_slides';

        $props = [
            'image'             => $imageName,
            'title'             => $request->title ?? null,
            'link'              => $request->link ?? null,
            'image_position'    => $request->image_position ?? null,
            'heading'           => $request->heading ?? null,
            'heading_bn'        => $request->heading_bn ?? null,
            'paragraph'         => $request->paragraph ?? null,
            'paragraph_bn'      => $request->paragraph_bn ?? null,
            'content_position'  => $request->content_position ?? null,
        ];

        $hs->setProps($props);
        $hs->save();
    }

    public function updateHomeSlide($id, $request)
    {
        $hs = $this->findHomeSlide($id);

        if ($request->file('slide_image')) {
            $imageName = $this->saveImage($request, 'slide_image', 'home_slide');
            $this->deleteImageIfExists($hs->prop('image'));
        }


        $props = [
            'image'             => $imageName ?? $hs->prop('image', null),
            'title'             => $request->title ?? null,
            'link'              => $request->link ?? null,
            'image_position'    => $request->image_position ?? null,
            'heading'           => $request->heading ?? null,
            'heading_bn'        => $request->heading_bn ?? null,
            'paragraph'         => $request->paragraph ?? null,
            'paragraph_bn'      => $request->paragraph_bn ?? null,
            'content_position'  => $request->content_position ?? null,
        ];

        $hs->setProps($props);
        $hs->save();
    }

    public function deleteHomeSlide($id)
    {
        $hs = $this->findHomeSlide($id);

        if (!empty($hs)) {
            $this->deleteImageIfExists($hs->prop('image'));
            $hs->delete();
        }
    }

    public function getAchievementCounters()
    {
        return StorageItem::ofType('achievement_counters')
            ->first();
    }

    public function saveAchievementCounters($request)
    {
        $ac = StorageItem::ofType('achievement_counters')->first();

        if (empty($ac)) {
            $ac = new StorageItem();
            $ac->type = 'achievement_counters';
        }

        $props = [];

        foreach ($request->counters as $key => $val) {
            $props[$key] = $val;
        }

        $ac->setProps($props);
        $ac->save();
    }

    public function findClient($id)
    {
        return StorageItem::ofType('clients')->where('id', $id)->first();
    }

    public function getClients()
    {
        return StorageItem::ofType('clients')
            ->get();
    }

    public function storeClient($request)
    {
        $client = new StorageItem();
        $client->type = 'clients';

        $logo = $this->saveImage($request, 'logo', 'client');


        $client->setProps([
            'name'  => $request->name,
            'logo'  => $logo
        ]);
        $client->save();
    }

    public function updateClient($id, $request)
    {
        $client = $this->findClient($id);

        if (!empty($request->file('logo'))) {
            $logo = $this->saveImage($request, 'logo', 'client');

            if ($client->prop('logo')) {
                $this->deleteImageIfExists($client->prop('logo'));
            }
        }

        $client->setProps([
            'name'  => $request->name,
            'logo'  => $logo ?? $client->prop('logo')
        ]);
        $client->save();
    }

    public function deleteClient($id)
    {
        $client = $this->findClient($id);

        if (!empty($client)) {
            $this->deleteImageIfExists($client->prop('logo'));
            $client->delete();
        }
    }

    public function findTestimonial($id)
    {
        return StorageItem::ofType('testimonials')
            ->whereId($id)
            ->first();
    }

    public function getTestimonials()
    {
        return StorageItem::ofType('testimonials')
            ->orderByDesc('id')
            ->get();
    }

    public function getApprovedTestimonials()
    {
        return StorageItem::ofType('testimonials')
            ->where('props->status', 'approved')
            ->get();
    }

    public function storeTestimonial($request)
    {
        if (!empty($request->file('photo'))) {
            $photo = $this->saveImage($request, 'photo', 'tp');
        }

        $testimonial = new StorageItem();
        $testimonial->type = 'testimonials';
        $testimonial->setProps([
            'person'            => $request->person,
            'person_bn'         => $request->person_bn ?? null,
            'designation'       => $request->designation,
            'designation_bn'    => $request->designation_bn ?? null,
            'sector'            => $request->sector ?? null,
            'sector_bn'         => $request->sector_bn ?? null,
            'testimonial'       => $request->testimonial,
            'testimonial_bn'    => $request->testimonial_bn ?? null,
            'photo'             => $photo ?? null,
            'status'            => 'approved',
        ]);
        $testimonial->save();
    }

    public function updateTestimonial($id, $request)
    {
        $testimonial = $this->findTestimonial($id);

        if (!empty($request->file('photo'))) {
            $photo = $this->saveImage($request, 'photo', 'tp');
            $this->deleteImageIfExists($testimonial->prop('photo'));
        }

        $testimonial->setProps([
            'person'            => $request->person,
            'person_bn'         => $request->person_bn ?? null,
            'designation'       => $request->designation,
            'designation_bn'    => $request->designation_bn ?? null,
            'sector'            => $request->sector ?? null,
            'sector_bn'         => $request->sector_bn ?? null,
            'testimonial'       => $request->testimonial,
            'testimonial_bn'    => $request->testimonial_bn ?? null,
            'photo'             => $photo ?? $testimonial->prop('photo', null),
            'status'            => $testimonial->prop('status', 'approved'),
        ]);
        $testimonial->save();
    }

    public function submitTestimonial($request)
    {
        $testimonial = new StorageItem();
        $testimonial->type = 'testimonials';
        $testimonial->setProps([
            'person'            => $request->person,
            'designation'       => $request->designation,
            'email'             => $request->email ?? null,
            'sector'            => $request->sector ?? null,
            'testimonial'       => $request->testimonial,
            'status'            => 'pending',
            'ip'                => $request->ip(),
        ]);
        $testimonial->save();
    }

    public function approveTestimonial($id)
    {
        $testimonial = $this->findTestimonial($id);

        if (!empty($testimonial)) {
            $testimonial->setProps(['status' => 'approved']);
            $testimonial->save();
        }
    }

    public function deleteTestimonial(mixed $id)
    {
        $testimonial = $this->findTestimonial($id);

        if (!empty($testimonial)) {
            $this->deleteImageIfExists($testimonial->prop('photo'));
            $testimonial->delete();
        }
    }

    public function findAward($id)
    {
        return StorageItem::ofType('awards')
            ->whereId($id)
            ->first();
    }

    public function getAwards()
    {
        return StorageItem::ofType('awards')
            ->orderByDesc('sort')
            ->get();
    }

    public function storeAward($request)
    {
        if (!empty($request->file('image'))) {
            $image = $this->saveImage($request, 'image', 'award');
        }

        $award = new StorageItem();
        $award->type = 'awards';
        $award->setProps([
            'title'             => $request->title,
            'title_bn'          => $request->title_bn ?? null,
            'organization'      => $request->organization,
            'organization_bn'   => $request->organization_bn ?? null,
            'year'              => $request->year,
            'image'             => $image ?? null,
        ]);
        $award->save();
    }

    public function updateAward($id, $request)
    {
        $award = $this->findAward($id);

        if (!empty($request->file('image'))) {
            $image = $this->saveImage($request, 'image', 'award');
            $this->deleteImageIfExists($award->prop('image'));
        }

        $award->setProps([
            'title'             => $request->title,
            'title_bn'          => $request->title_bn ?? null,
            'organization'      => $request->organization,
            'organization_bn'   => $request->organization_bn ?? null,
            'year'              => $request->year,
            'image'             => $image ?? $award->prop('image', null),
        ]);
        $award->save();
    }

    public function deleteAward($id)
    {
        $award = $this->findAward($id);

        if (!empty($award)) {
            $this->deleteImageIfExists($award->prop('image'));
            $award->delete();
        }
    }

    public function getContactInfo()
    {
        return StorageItem::ofType('contact_info')->first();
    }

    public function saveContactInfo($request)
    {
        $ci = StorageItem::firstOrNew([
            'type'  => 'contact_info'
        ]);

        $props = [];

        foreach ($request->contact_info as $key => $val) {
            $props[$key] = !empty($val) ? $val : null;
        }

        $ci->setProps($props);
        $ci->save();
    }

    public function getSiteSettings()
    {
        return StorageItem::ofType('site_settings')->first();
    }

    public function saveSiteSettings($request)
    {
        $ss = StorageItem::firstOrNew([
            'type'  => 'site_settings'
        ]);

        $section = $request->input('settings_section');
        $props   = [];

        if ($section === 'branding') {
            $logo = $ss->prop('logo');

            if ($request->boolean('remove_logo')) {
                $this->deleteImageIfExists($logo);
                $logo = null;
            } elseif (!empty($request->file('logo'))) {
                $this->deleteImageIfExists($logo);
                $logo = $this->saveImage($request, 'logo', 'logo');
            } elseif (!empty($request->logo_url)) {
                $this->deleteImageIfExists($logo);
                $logo = $request->logo_url;
            }

            $favicon = $ss->prop('favicon');

            if (!empty($request->file('favicon'))) {
                $this->deleteImageIfExists($favicon);
                $favicon = $this->saveImage($request, 'favicon', 'favicon');
            }

            $props['logo']                  = $logo;
            $props['favicon']               = $favicon;
            $props['logo_size']             = $request->logo_size ?: 96;
            $props['logo_size_mobile']      = $request->logo_size_mobile ?: 56;
            $props['show_logo_mobile']      = $request->boolean('show_logo_mobile');
            $props['footer_description']    = $request->footer_description ?? null;
            $props['footer_description_bn'] = $request->footer_description_bn ?? null;
            $props['copyright_name']        = $request->copyright_name ?? null;
            $props['copyright_name_bn']     = $request->copyright_name_bn ?? null;
        }

        if ($section === 'projects_fab') {
            $props['projects_fab_enabled']  = $request->boolean('projects_fab_enabled');
            $props['projects_fab_link']     = $request->projects_fab_link ?? null;
            $props['projects_fab_icon']     = $request->projects_fab_icon ?: 'fa-diagram-project';
            $props['projects_fab_position'] = $request->projects_fab_position ?: 'bottom-right';
            $props['projects_fab_label']    = $request->projects_fab_label ?? null;
            $props['projects_fab_label_bn'] = $request->projects_fab_label_bn ?? null;
        }

        if ($section === 'splash') {
            $splashLogo = $ss->prop('splash_logo');

            if ($request->boolean('remove_splash_logo')) {
                $this->deleteImageIfExists($splashLogo);
                $splashLogo = null;
            } elseif (!empty($request->file('splash_logo'))) {
                $this->deleteImageIfExists($splashLogo);
                $splashLogo = $this->saveImage($request, 'splash_logo', 'splash_logo');
            } elseif (!empty($request->splash_logo_url)) {
                $this->deleteImageIfExists($splashLogo);
                $splashLogo = $request->splash_logo_url;
            }

            $props['splash_enabled']            = $request->boolean('splash_enabled');
            $props['splash_bg_color']           = $request->splash_bg_color ?: '#0d1f17';
            $props['splash_title_color']        = $request->splash_title_color ?: '#ffffff';
            $props['splash_subtitle_color']     = $request->splash_subtitle_color ?: '#34d399';
            $props['splash_title']              = $request->splash_title ?? null;
            $props['splash_title_bn']           = $request->splash_title_bn ?? null;
            $props['splash_subtitle']           = $request->splash_subtitle ?? null;
            $props['splash_subtitle_bn']        = $request->splash_subtitle_bn ?? null;
            $props['splash_fade_in_ms']         = $request->splash_fade_in_ms ?: 700;
            $props['splash_hold_ms']            = $request->splash_hold_ms ?: 1200;
            $props['splash_fade_out_ms']        = $request->splash_fade_out_ms ?: 600;
            $props['splash_logo']               = $splashLogo;
            $props['splash_logo_size']          = $request->splash_logo_size ?: 100;
            $props['splash_title_font_size']    = $request->splash_title_font_size ?: 32;
            $props['splash_subtitle_font_size'] = $request->splash_subtitle_font_size ?: 14;
        }

        if ($section === 'blog_bn_text') {
            $props['blog_bn_font_size'] = $request->blog_bn_font_size ?: 16;
        }

        if ($section === 'blog_grid') {
            $props['blog_grid_desktop_cols'] = $request->blog_grid_desktop_cols ?: 4;
            $props['blog_grid_mobile_cols']  = $request->blog_grid_mobile_cols ?: 2;
            $props['blog_search_enabled']    = $request->boolean('blog_search_enabled');
        }

        if ($section === 'seismic') {
            $props['seismic_enabled']        = $request->boolean('seismic_enabled');
            $props['seismic_url']            = $request->seismic_url ?: 'https://earthquakebd23.netlify.app/';
            $props['seismic_label']          = $request->seismic_label ?? null;
            $props['seismic_label_bn']       = $request->seismic_label_bn ?? null;
            $props['seismic_iframe_height']  = $request->seismic_iframe_height ?: 800;
        }

        if (!empty($props)) {
            $ss->setProps($props);
        }
        $ss->save();
    }

    public function saveNavOrder($request)
    {
        $ss = StorageItem::firstOrNew([
            'type'  => 'site_settings'
        ]);

        $ss->setProps([
            'nav_order' => $request->nav_order ?? [],
        ]);
        $ss->save();
    }

    public function getHeroSliderSettings()
    {
        return StorageItem::ofType('hero_slider_settings')->first();
    }

    public function saveHeroSliderSettings($request)
    {
        $hs = StorageItem::firstOrNew([
            'type'  => 'hero_slider_settings'
        ]);

        $hs->setProps([
            'overlay_color'         => $request->overlay_color ?? '#000000',
            'overlay_opacity_top'   => $request->overlay_opacity_top ?? 8,
            'overlay_opacity_bottom'=> $request->overlay_opacity_bottom ?? 35,
            'blend_mode'            => $request->blend_mode ?? 'normal',
            'hero_height_desktop'   => $request->hero_height_desktop ?: 100,
            'hero_height_mobile'    => $request->hero_height_mobile ?: 100,
            'heading'               => $request->heading ?? '',
            'heading_bn'            => $request->heading_bn ?? '',
            'paragraph'             => $request->paragraph ?? '',
            'paragraph_bn'          => $request->paragraph_bn ?? '',
            'button1_label'         => $request->button1_label ?? '',
            'button1_label_bn'      => $request->button1_label_bn ?? '',
            'button1_link'          => $request->button1_link ?? '',
            'button2_label'         => $request->button2_label ?? '',
            'button2_label_bn'      => $request->button2_label_bn ?? '',
            'button2_link'          => $request->button2_link ?? '',
            'heading_font'          => $request->heading_font ?: 'Poppins',
            'heading_size'          => $request->heading_size ?: 'md',
            'heading_color'         => $request->heading_color ?: '#ffffff',
            'paragraph_font'        => $request->paragraph_font ?: 'Poppins',
            'paragraph_size'        => $request->paragraph_size ?: 'md',
            'paragraph_color'       => $request->paragraph_color ?: '#ffffff',
            'heading_shadow'        => $request->heading_shadow ?: 'none',
            'paragraph_shadow'      => $request->paragraph_shadow ?: 'none',
            'content_position'      => $request->content_position ?: 'bottom-left',
        ]);
        $hs->save();
    }

    public function getVideoPageSettings()
    {
        return StorageItem::ofType('video_page')->first();
    }

    public function saveVideoPageSettings($request)
    {
        $vp = StorageItem::firstOrNew([
            'type'  => 'video_page'
        ]);

        $vp->setProps([
            'project_ids' => $request->project_ids ?? [],
        ]);
        $vp->save();
    }

    public function getAboutPage()
    {
        return StorageItem::ofType('about_page')->first();
    }

    public function saveAboutPage($request)
    {
        $ap = StorageItem::firstOrNew([
            'type'  => 'about_page'
        ]);

        $heroImage = $ap->prop('hero_image');

        if (!empty($request->file('hero_image'))) {
            $this->deleteImageIfExists($heroImage);
            $heroImage = $this->saveImage($request, 'hero_image', 'about_hero');
        }

        $slides = [];

        foreach ([1, 2, 3] as $i) {
            $slideImage = $ap->prop("slide_{$i}_image");

            if (!empty($request->file("slide_{$i}_image"))) {
                $this->deleteImageIfExists($slideImage);
                $slideImage = $this->saveImage($request, "slide_{$i}_image", "about_slide");
            }

            $slides["slide_{$i}_image"] = $slideImage;
            $slides["slide_{$i}_title"] = $request->input("slide_{$i}_title");
            $slides["slide_{$i}_title_bn"] = $request->input("slide_{$i}_title_bn");
            $slides["slide_{$i}_caption"] = $request->input("slide_{$i}_caption");
            $slides["slide_{$i}_caption_bn"] = $request->input("slide_{$i}_caption_bn");
        }

        $ap->setProps(array_merge([
            'hero_label'            => $request->hero_label,
            'hero_label_bn'         => $request->hero_label_bn,
            'hero_heading'          => $request->hero_heading,
            'hero_heading_bn'       => $request->hero_heading_bn,
            'hero_image'            => $heroImage,

            'intro_heading'         => $request->intro_heading,
            'intro_heading_bn'      => $request->intro_heading_bn,
            'intro_text'            => $request->intro_text,
            'intro_text_bn'         => $request->intro_text_bn,

            'point_1'               => $request->point_1,
            'point_1_bn'            => $request->point_1_bn,
            'point_2'               => $request->point_2,
            'point_2_bn'            => $request->point_2_bn,
            'point_3'               => $request->point_3,
            'point_3_bn'            => $request->point_3_bn,
            'point_4'               => $request->point_4,
            'point_4_bn'            => $request->point_4_bn,

            'about_heading'         => $request->about_heading,
            'about_heading_bn'      => $request->about_heading_bn,
            'about_text'            => $request->about_text,
            'about_text_bn'         => $request->about_text_bn,

            'vision_heading'        => $request->vision_heading,
            'vision_heading_bn'     => $request->vision_heading_bn,
            'vision_text'           => $request->vision_text,
            'vision_text_bn'        => $request->vision_text_bn,
        ], $slides));
        $ap->save();
    }
}
