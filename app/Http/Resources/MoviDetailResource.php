<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\EntertainmentGenres;
use App\Models\EntertainmentCast;
use App\Models\Entertainment;
use App\Models\Subscription;
use App\Models\EntertainmentDownload;
use App\Models\Like;
use App\Models\UserMovies;
use App\Models\SiteSetting;
use App\Http\Resources\CastCrewListResource;
use App\Http\Resources\GenresResource;
use App\Http\Resources\MovieResource;
use App\Http\Resources\ReviewResource;
use Carbon\Carbon;


class MoviDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        $casts = [];
        $directors = [];

        $talentMappings = $this->relationLoaded('entertainmentTalentMappings')
            ? $this->entertainmentTalentMappings
            : EntertainmentCast::with('talentprofile')
                ->where('entertainment_id', $this->id)
                ->get();

        foreach ($talentMappings as $mapping) {
            if ($mapping && $mapping->talentprofile) {
                if ($mapping->talentprofile->type === 'actor') {
                    $casts[] = $mapping->talentprofile;
                } elseif ($mapping->talentprofile->type === 'director') {
                    $directors[] = $mapping->talentprofile;
                }
            }
        }

        $genre_data = [];
        $genres = $this->entertainmentGenerMappings;

        if ($genres) {
            foreach($genres as $genre){
                if ($genre && $genre->genre) {
                    $genre_data[] = $genre->genre;
                }
            }
        }

        $genreIds = $genres->pluck('genre_id')->filter()->unique()->values();
        $more_items = $genreIds->isEmpty()
            ? collect()
            : Entertainment::where('type', 'movie')
                ->where('status', 1)
                ->where('id', '!=', $this->id)
                ->whereHas('entertainmentGenerMappings', function ($query) use ($genreIds) {
                    $query->whereIn('genre_id', $genreIds);
                })
                ->with(['entertainmentGenerMappings', 'entertainmentStreamContentMappings'])
                ->orderBy('release_date', 'desc')
                ->orderBy('id', 'desc')
                ->limit(20)
                ->get();


        $downloadMappings = $this->entertainmentDownloadMappings ? $this->entertainmentDownloadMappings->toArray() : [];

        if ($this->download_status == 1) {

            if($this->download_type != null &&  $this->download_url !=null){

            $downloadData = [
                'type' => $this->download_type,
                'url' => $this->download_url,
                'quality' => 'default',
            ];
            $downloadMappings[] = $downloadData;
         }
        }
        $user = getApiUser();
        $purchase = $user
            ? UserMovies::active()->where('user_id', $user->id)->where('movie_id', $this->id)->first()
            : null;
        $isPurchased = (bool) $purchase;
        $requiresPurchase = strtolower((string) $this->movie_access) !== 'free';
        $canAccessMedia = !$requiresPurchase || $isPurchased;
        $download = null;
        $isLiked = null;
        $is_like = 0;

        if ($user) {
            $download = EntertainmentDownload::where('entertainment_id', $this->entertainment_id)
                ->where('user_id', $user->id)
                ->where('entertainment_type', 'episode')
                ->where('is_download', 1)
                ->first();

            $isLiked = Like::where('entertainment_id', $this->id)
                ->where('user_id', $user->id)
                ->first();

            if ($isLiked) {
                $is_like = 1;
            }
        }


        $streamLinks = [];

        if ($this->entertainmentStreamContentMappings) {
            foreach ($this->entertainmentStreamContentMappings as $stream) {
                if (!empty($stream->url) && $stream->url !== '[]') {
                    $streamLinks[] = [
                        'quality' => $stream->quality,
                        'url' => $stream->url,
                    ];
                }
            }
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => strip_tags($this->description),
            'screenshots' => array_map(
                fn ($path) => \Illuminate\Support\Facades\Storage::disk('s3')->url($path),
                $this->screenshots ?? []
            ),
            'trailer_url_type' => $this->trailer_url_type,
            'type' => $this->type,
            'movie_access' => $this->movie_access,
            'trailer_url' => $this->trailer_url,
            'language' => $this->language,
            'imdb_rating' => $this->IMDb_rating,
            'content_rating' => $this->content_rating,
            'watched_time' => optional($this->continue_watch)->watched_time ?? null,
            'total_watched_time' => optional($this->continue_watch)->total_watched_time ?? null,
            'duration' => $this->duration,
            'release_date' => $this->release_date,
            'release_year' => Carbon::parse($this->release_date)->year,
            'is_restricted' => $this->is_restricted,
            'video_upload_type' => $this->video_upload_type,
            'video_url_input' => $canAccessMedia ? $this->video_url_input : null,
            'enable_quality' => $this->enable_quality,
            'is_download' => $this->is_download ?? false,
            'download_status' => $this->download_status,
            'download_type' => $this->download_type,
            'download_url' => $canAccessMedia ? $this->download_url : null,
            'enable_download_quality' => $this->enable_download_quality,
            'download_quality' => $canAccessMedia ? $downloadMappings : [],
            'poster_image' => $this->poster_url,
            'thumbnail_image' => $this->thumbnail_url,
            'is_watch_list' => $this->is_watch_list ?? false,
            'is_likes' => $is_like,
            'your_review' => $this->your_review ?? null,
            'total_review' => $this->total_review ?? 0,
            'genres' => GenresResource::collection($genre_data),
            'reviews' => ReviewResource::collection($this->reviews ?? collect()),
            'three_reviews' => ReviewResource::collection(($this->reviews ?? collect())->take(3)),
            'video_links' => $canAccessMedia ? $streamLinks : [],
            'casts' => CastCrewListResource::collection($casts),
            'directors' => CastCrewListResource::collection($directors),
            'more_items' => MovieResource::collection($more_items),
            'status' => $this->status,
            'download_id' => !empty($download) ? $download->id: null,
            'is_play' => $this->is_play,
            'is_purchased' => $isPurchased,
            'rental_purchased_at' => $purchase?->created_at?->toIso8601String(),
            'rental_expires_at' => $purchase?->expiresAt()->toIso8601String(),
            'rental_remaining_days' => $purchase?->remainingDays(),
            'requires_purchase' => $requiresPurchase,
            'wallet_balance' => $user
                ? (float) \App\Models\UserWallet::where('user_id', $user->id)->value('balance')
                : 0,
            'rental_price' => SiteSetting::rentalPrice($this->type === 'tvshow' ? 'tvshow' : 'movie'),
            'stripe_minimum_charge' => (float) config('services.stripe.minimum_charge', 150),
            'currency' => strtoupper((string) config('services.stripe.currency', 'pkr')),

        ];
    }
}
