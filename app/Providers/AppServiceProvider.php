<?php

namespace App\Providers;

use App\Models\BuyerInquiry;
use App\Models\CitizenQuestion;
use App\Models\Message;
use App\Models\VillageProfile;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['layouts.public', 'errors.*'], function ($view): void {
            $view->with('villageProfile', VillageProfile::first());
        });

        View::composer('layouts.admin', function ($view): void {
            $view->with('villageProfile', VillageProfile::first());
            $view->with('unreadMessagesCount', Message::unread()->count());
            $view->with('newInquiriesCount', BuyerInquiry::new()->count());
            $view->with('unansweredQuestionsCount', CitizenQuestion::unanswered()->count());
        });
    }
}
