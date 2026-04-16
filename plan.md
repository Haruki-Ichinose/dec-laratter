# dec-laratter / DevTrail Implementation Plan

## Summary

`dec-laratter` will become **DevTrail**, a developer-focused social app that turns build logs, learning notes, bug investigations, releases, and AtCoder study records into a searchable technical portfolio.

The product should not look like a generic Twitter clone. Its portfolio value is in **classification, search, and analysis**:

- DevLogs are categorized by work type.
- Tags organize technologies and algorithm topics.
- AtCoder records are tracked manually as learning logs.
- Profiles summarize each developer's strengths and recent activity.
- A later LLM feature will analyze logs and return evidence-backed feedback.

The current implementation should keep Laravel 10, Breeze, Blade, Tailwind, the existing `tweets` table, favorites, and follows. The app should gradually rename and reinterpret `Tweet` as `DevLog` without breaking the existing database shape too early.

## Product Definition

### One-line Description

DevTrail is a developer SNS for recording build work, learning, debugging, releases, and AtCoder practice, then turning those logs into a searchable portfolio of technical growth.

### Target Users

- Developers who want to keep a public record of what they build and learn.
- Students preparing a technical portfolio.
- Engineers who want to track AtCoder practice alongside application development.
- Small developer communities that want lightweight learning and progress sharing.

### Demo Scenario

1. Log in as a demo developer.
2. Open the Timeline and see recent DevLogs from multiple users.
3. Filter by `AtCoder Log` and `needs_review`.
4. Open an AtCoder record and inspect the problem URL, algorithm tags, result status, and review status.
5. Create a new Build Log with project name and tags.
6. Bookmark another user's useful log.
7. Open My Trail and see counts by log type, frequently used tags, recent logs, AC count, and review backlog.
8. Open a public profile and see that user's technical activity summary.

## Current State

### Existing Strengths

- Laravel Breeze authentication is already present.
- Users can create, update, view, and delete posts.
- Users can favorite posts.
- Users can follow other users.
- There are existing pivot tables for favorites and follows.
- The app already has basic Blade views and Tailwind setup.

### Gaps Before Portfolio Use

- README is nearly empty.
- The landing page is still the Laravel default page.
- UI text still says Tweet / Mypage / Index.
- Existing screens look like a tutorial app rather than a product.
- There is no domain concept beyond generic tweets.
- There are no tags, search filters, profile analytics, or AtCoder-specific fields.
- Authorization is incomplete for edit/delete ownership and private visibility.
- There are no feature tests for the core SNS behavior.

## Development Rules

- Keep Laravel 10 + Breeze + Blade + Tailwind.
- Do not introduce React, Inertia, or a separate API frontend.
- Keep the existing `tweets` table initially for migration safety.
- Treat the existing `Tweet` model as the temporary DevLog model.
- Add product-facing routes under `/logs`, `/my-trail`, `/atcoder`, `/profiles`, and `/tags`.
- Prefer small, testable milestones.
- Run `php artisan test` and `npm run build` before portfolio-ready commits.
- Do not add AtCoder scraping or API automation in v1.

## Milestone 0: Repository Hygiene

Prepare the repository so the project is understandable on GitHub.

Tasks:

- Replace the placeholder README with a DevTrail-focused README.
- Add this `plan.md`.
- Confirm `.env.example` supports local setup.
- Keep a note that `Tweet` naming is an implementation compatibility layer, not the final product language.

Done:

- GitHub readers can understand the product without opening code.
- README links to this plan.
- The plan includes future LLM feedback as a later milestone.

## Milestone 1: DevTrail Branding

Turn the tutorial-looking app into a product.

Tasks:

- Replace `/` with a DevTrail landing page.
- Show the product value, target user, and login/register calls to action.
- Replace `/dashboard` with a workflow hub.
- Rename UI labels from `Tweet` to `DevLog`.
- Rename navigation to `Timeline`, `New Log`, `My Trail`, `Explore`, and `Profile`.
- Fix Blade typos and mismatched component closing tags.

Done:

- The first screen no longer looks like Laravel default.
- A logged-in user can understand where to create, search, and review logs.

## Milestone 2: DevLog Domain Model

Extend the existing post model into developer logs.

Tasks:

- Add DevLog fields to `tweets`: `title`, `body`, `log_type`, `visibility`, `project_name`, `worked_on`.
- Keep `tweet` and `description` temporarily for compatibility.
- Use fixed log types: `build`, `bug`, `learning`, `atcoder`, `release`, `solved`.
- Use fixed visibility values: `public`, `private`.
- Update create/edit forms for the new fields.
- Display logs as cards with author, type, tags, date, project, excerpt, and counts.

Done:

- Users can create a Build Log, Learning Note, Bug Hunt, Release, Solved note, or AtCoder Log.
- Existing posts still display using fallback attributes.

## Milestone 3: Tags, Search, And Classification

Make logs searchable and portfolio-like.

Tasks:

- Add `tags` table.
- Add `tag_tweet` pivot table.
- Let users enter comma-separated tags on create/edit.
- Normalize empty and duplicate tags.
- Add filters for keyword, log type, tag, project name, result status, and review status.
- Add `/tags/{tag}` route for tag timelines.
- Default sorting to newest first.

Done:

- A user can filter logs by technology, algorithm topic, project, and type.
- Tags are reusable across Build Logs and AtCoder Logs.

## Milestone 4: AtCoder Log

Treat AtCoder practice as one kind of development log.

Tasks:

- Show AtCoder-specific fields only when `log_type = atcoder`.
- Store `problem_title`, `problem_url`, `contest_name`, `difficulty_label`, `language`, `result_status`, `review_status`, and `next_review_on`.
- Use fixed result statuses: `not_tried`, `tried`, `accepted`.
- Use fixed review statuses: `unreviewed`, `needs_review`, `reviewed`.
- Add `/atcoder` page with filters for `needs_review`, `accepted`, and tags.
- Do not fetch AtCoder data automatically.

Done:

- Users can manually record AtCoder learning.
- Users can find problems that need review.
- AtCoder records strengthen the developer-learning story without external API risk.

## Milestone 5: Social Layer

Refine the existing SNS functions around developer learning.

Tasks:

- Rebrand favorites as bookmarks or useful logs.
- Keep the existing `tweet_user` pivot initially.
- Prevent duplicate bookmark attempts in controller logic.
- Prevent users from following themselves.
- Add a following-only timeline.
- Restrict edit/delete to the log owner.
- Hide private logs from other users.

Done:

- The social layer supports discovery without compromising ownership or privacy.
- Existing favorites and follows become meaningful DevTrail features.

## Milestone 6: Profile And Analytics

Make each profile show technical growth.

Tasks:

- Add `bio`, `github_url`, and `atcoder_id` to users.
- Add public profile route `/profiles/{user}`.
- Show recent logs, total logs, AtCoder logs, accepted count, review backlog, and frequently used tags.
- Add `/my-trail` for the logged-in user's own analytics.
- Group My Trail by log type, project, tag, and AtCoder review status.
- Use database aggregation only; do not add async jobs or cache yet.

Done:

- A profile can be used as a lightweight technical portfolio.
- My Trail helps the user inspect their own learning patterns.

## Milestone 7: Portfolio Finish

Make the repository presentable.

Tasks:

- Add `DemoSeeder` with developers, logs, tags, AtCoder records, bookmarks, and follows.
- Make `php artisan migrate:fresh --seed` produce a stable demo state.
- Add README sections for problem setting, target users, main features, DB design, search/classification/analytics, demo steps, and future work.
- Add screenshots after the UI stabilizes.
- Add a 3-minute demo script.

Done:

- GitHub clearly presents DevTrail as a product, not a tutorial clone.
- The demo can be repeated from seed data.
- `php artisan test` and `npm run build` pass.

## Milestone 8: Dev Insight LLM Feedback

Add a future AI feature that analyzes accumulated logs and gives evidence-backed feedback.

Purpose:

- Help users understand their technical strengths.
- Identify repeated weak points or review backlogs.
- Generate portfolio and interview phrasing from real logs.
- Keep the LLM grounded in source logs rather than generic advice.

Initial behavior:

- Add a `Dev Insight` section to My Trail.
- Provide buttons for `Analyze last 30 days` and `Analyze all time`.
- Analyze only the authenticated user's own logs.
- Include private logs only for the owner.
- Save analysis results rather than generating on every page load.

Suggested report fields:

- `user_id`
- `period`
- `summary`
- `strengths`
- `improvement_points`
- `recommended_next_actions`
- `portfolio_phrases`
- `source_log_ids`
- `model`
- `status`

LLM output requirements:

- Use a strict JSON schema.
- Require evidence from source logs.
- Avoid unsupported claims.
- Include source log IDs for each major strength or improvement point.
- Make clear that feedback is reflective guidance, not an objective evaluation.

UI:

- Summary card.
- Technical strengths.
- Improvement points.
- Recommended next actions.
- Portfolio phrases.
- Referenced DevLogs.

Done:

- Users can generate a grounded self-analysis report.
- Reports are private to the owner.
- The feature is clearly distinct from `dec-camjyo`: DevTrail uses LLM for personal growth analysis, while dec-camjyo uses LLM for document-grounded business workflow support.

## Deployment Policy

DevTrail is a portfolio demo, not a formally released public SNS.

- Deploy a demo environment so reviewers can operate the app.
- Use seeded demo developers, DevLogs, tags, and AtCoder records.
- Do not position the service as a public community with moderation guarantees.
- Disable or clearly constrain real user-generated content if deployed publicly.
- Present the app as a working prototype that demonstrates SNS design, tagging, search, analytics, and future LLM feedback.

## Public Routes

Target routes:

- `/`: DevTrail landing
- `/dashboard`: workflow hub
- `/logs`: full timeline
- `/logs/create`: create DevLog
- `/logs/{log}`: DevLog detail
- `/my-trail`: personal analytics
- `/atcoder`: AtCoder Log index
- `/profiles/{user}`: public developer profile
- `/tags/{tag}`: tag timeline

Compatibility routes:

- Existing `/tweet` routes may remain temporarily as redirects or compatibility aliases.

## Test Plan

Feature tests:

- Guests cannot create logs.
- Authenticated users can create, edit, and delete their own logs.
- Users cannot edit or delete someone else's log.
- AtCoder fields can be saved for `log_type = atcoder`.
- Tags can be attached to logs.
- Keyword, log type, tag, result status, and review status filters work.
- Follow and unfollow do not duplicate relationships.
- Bookmark and unbookmark do not duplicate relationships.
- Private logs are visible only to the owner.
- Public profiles do not expose private logs.

Unit tests:

- User follow relationships.
- Tweet/DevLog tag relationship.
- Fixed status values for AtCoder result and review states.
- Profile analytics aggregation.

Manual verification:

- `php artisan migrate:fresh --seed`
- `php artisan test`
- `npm run build`
- Login as demo user.
- Create Build Log and AtCoder Log.
- Filter by tag and review status.
- View My Trail and public profile.

## Assumptions

- The first implementation keeps `Tweet` as the model class and `tweets` as the table.
- Product language should say DevLog, not Tweet.
- AtCoder records are manual in v1.
- AI is not part of the first release; it belongs in Milestone 8.
- DevTrail should become the second strongest portfolio app after `dec-camjyo`.
