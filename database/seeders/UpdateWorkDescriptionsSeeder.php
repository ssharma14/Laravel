<?php

namespace Database\Seeders;

use App\Models\Work;
use Illuminate\Database\Seeder;

/**
 * Rewrites the project cards' descriptions, tags, images and order (Dec 2026).
 *
 * Safe to run more than once. Works are matched by their current title;
 * any title not found is reported and skipped.
 *
 * Run: php artisan db:seed --class=UpdateWorkDescriptionsSeeder --force
 */
class UpdateWorkDescriptionsSeeder extends Seeder
{
    public function run(): void
    {
        $works = [
            'Framingham Risk Calculator' => [
                'img_path' => '/images/framingham-risk-calculator.webp',
                'sort_order' => 1,
                'description' => 'Rebuilt a legacy ASP.NET Web Forms heart-risk calculator as a full-stack app. A tested C# library does the scoring behind an ASP.NET Core API; the React + TypeScript front end shows results instantly, and an LLM explains each one in plain language.',
            ],
            'Oilers Analytics' => [
                'img_path' => '/images/oilers-analytics.webp',
                'sort_order' => 2,
                'description' => 'Live Edmonton Oilers dashboard on the NHL API: D3.js shot maps, Chart.js Corsi game-flow, player radar and recent-form charts, served over GraphQL by an Apollo Server + Express API. An "Ask about the season" box uses RAG: a LangGraph flow classifies each question, pulls the right stats from a Qdrant vector database with metadata filters, and an LLM answers from those stats only.',
                'features' => 'React, TypeScript, GraphQL, Apollo, D3.js, Chart.js, Node.js, Express, RAG, LangGraph, Qdrant',
            ],
            'Wordle' => [
                'img_path' => '/images/wordle.webp',
                'sort_order' => 3,
                'title' => 'Word Game',
                'description' => 'A daily word-guessing game in React with 4, 5 and 6-letter modes, colour-coded feedback and an on-screen keyboard. Players can sign up to keep their stats and streaks, through a Payload CMS + MongoDB API running in Docker on Google Cloud Run.',
                'features' => 'React, Vite, Payload CMS, Next.js, MongoDB, Docker, Cloud Run',
            ],
            'Skill Management' => [
                'img_path' => '/images/skill-management.webp',
                'sort_order' => 4,
                'description' => 'Drupal 11 app for tracking skills: a React picker with autocomplete, levels calculated on the server, and a custom JSON API that keeps each visitor\'s data private with CSRF protection.',
            ],
            'Drupal Content Hub' => [
                'img_path' => '/images/drupal-content-hub.webp',
                'sort_order' => 5,
                'description' => 'Drupal 11 site with structured content, taxonomy and Search API faceted search with AJAX filtering; a custom module tunes search ranking and featured content.',
            ],
            'Ogilvie LLP' => [
                'img_path' => '/images/ogilvie-llp.webp',
                'sort_order' => 6,
                'description' => 'A custom WordPress website developed for Ogilvie LLP while at Web3, featuring Moneris online payment integration. The project subsequently won the 2018 ACE Award in the Website Under $50,000 category.',
            ],
        ];

        foreach ($works as $title => $changes) {
            // Also match the new title, so a second run still finds the work.
            $work = Work::where('title', $title)
                ->orWhere('title', $changes['title'] ?? $title)
                ->first();

            if (! $work) {
                $this->command->warn("Not found, skipped: {$title}");
                continue;
            }

            $work->update($changes);
            $this->command->info("Updated: {$work->title} (position {$work->sort_order})");
        }
    }
}
