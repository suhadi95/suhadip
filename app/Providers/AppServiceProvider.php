<?php

namespace App\Providers;

use App\Models\AcademicPosition;
use App\Models\Article;
use App\Models\Author;
use App\Models\Award;
use App\Models\Category;
use App\Models\Certification;
use App\Models\CommunityService;
use App\Models\Course;
use App\Models\DigitalProject;
use App\Models\DigitalProjectMedia;
use App\Models\DigitalProjectMember;
use App\Models\EditorialExperience;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Expertise;
use App\Models\FundingGrant;
use App\Models\IntellectualProperty;
use App\Models\Media;
use App\Models\Profile;
use App\Models\Publication;
use App\Models\PublicationAuthor;
use App\Models\Research;
use App\Models\ResearchMember;
use App\Models\ServiceMember;
use App\Models\SiteSetting;
use App\Models\SlugRedirect;
use App\Models\SocialLink;
use App\Models\SocialMediaAccount;
use App\Models\Tag;
use App\Models\TeachingActivity;
use App\Models\User;
use App\Policies\AdminResourcePolicy;
use App\Policies\UserPolicy;
use App\Services\PublicSiteContext;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(PublicSiteContext::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        URL::defaults(['locale' => config('localization.default_locale', 'id')]);

        View::composer(['components.layouts.public', 'components.public.*', 'public.*'], function ($view): void {
            $view->with('siteContext', app(PublicSiteContext::class));
        });
        Gate::policy(User::class, UserPolicy::class);

        foreach ([
            Profile::class,
            Education::class,
            Experience::class,
            AcademicPosition::class,
            Expertise::class,
            Course::class,
            TeachingActivity::class,
            Research::class,
            ResearchMember::class,
            CommunityService::class,
            ServiceMember::class,
            FundingGrant::class,
            Author::class,
            Publication::class,
            PublicationAuthor::class,
            EditorialExperience::class,
            IntellectualProperty::class,
            Certification::class,
            Award::class,
            DigitalProject::class,
            DigitalProjectMember::class,
            DigitalProjectMedia::class,
            Category::class,
            Tag::class,
            Article::class,
            Media::class,
            SiteSetting::class,
            SocialLink::class,
            SocialMediaAccount::class,
            SlugRedirect::class,
        ] as $modelClass) {
            Gate::policy($modelClass, AdminResourcePolicy::class);
        }

        Gate::define('access-admin', fn (User $user): bool => $user->isAdmin());
    }
}
