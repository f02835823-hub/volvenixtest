# VOLVENIX — Daily AI Prompt Pack (15 Days)

This document captures the 15-day prompt workflow for generating implementation assets with ChatGPT or another coding AI.

## Day 1 — Master Database + Architecture

### Prompt 1 — System Architect
Act as a senior SaaS architect.

Design a production-ready database schema for an AI tools intelligence platform called Volvenix.

Requirements:
- Categories → Subcategories → Specializations hierarchy
- Tools belong to specializations
- Store features, scores, rankings, insights
- Weekly AI-generated updates
- Users + favorites
- Sponsored tools
- Comparison pages

Output:
1. MySQL schema (optimized for read-heavy traffic)
2. Indexing strategy
3. Table relationships
4. Scalability considerations for 100K users

Use clean naming conventions and avoid over-normalization.

### Prompt 2 — Project Structure
Generate a clean PHP project folder structure for a scalable AI directory platform.

Environment:
- PHP 8
- MySQL
- Hostinger hosting
- LiteSpeed cache
- MVC-lite architecture

Include:
- public routes
- admin panel
- API endpoints
- cron jobs
- templates
- assets

Explain purpose of each folder.

## Day 2 — Admin Dashboard

Generate a secure PHP admin dashboard.

Features:
- admin login system
- add/edit/delete tools
- manage categories and specializations
- upload tool logo
- toggle sponsored tools
- edit tool description

Requirements:
- PDO prepared statements
- CSRF protection
- clean reusable layout
- minimal dependencies

Provide full working PHP files.

## Day 3 — Taxonomy Pages

Create dynamic PHP pages for taxonomy browsing.

Routes:
- `/category/{slug}`
- `/specialization/{slug}`

Each page should:
- fetch tools from database
- show ranking order
- paginate results
- SEO-friendly titles
- fast SQL queries

Include controller + template example.

## Day 4 — Tool Page Engine

Build a complete AI tool detail page in PHP.

Display:
- tool overview
- features list
- pros and cons
- best use cases
- specialization ranking
- alternatives
- ranking explanation
- sponsored badge if applicable

Optimize for performance:
- single query fetch
- cached results

Provide full template and backend logic.

## Day 5 — Auto Scoring Engine

Create a PHP scoring engine for ranking AI tools.

Score formula:
- Feature depth (40%)
- Evaluation score (25%)
- Update freshness (20%)
- Popularity seed (15%)

Requirements:
- calculate scores weekly
- store results in `tool_scores` table
- never calculate during page load

Output: `calculate_scores.php` script.

## Day 6 — Weekly AI Update Worker

Create a PHP cron job script that runs weekly.

Tasks:
- call AI API
- regenerate tool summaries
- generate pros and cons
- update ranking explanations
- store results in database

Requirements:
- retry handling
- logging system
- batch processing (avoid API overload)

Output production-ready cron script.

## Day 7 — Homepage Intelligence

Create a dynamic homepage for an AI intelligence platform.

Sections:
- Top Tools This Week
- Category Leaders
- Rising Tools
- Newly Added Tools

All sections must load from database queries.

Optimize for:
- caching
- fast load time
- SEO structure

## Day 8 — Comparison Engine

Build a dynamic comparison system.

URL format:
- `/compare/{tool1}-vs-{tool2}`

Features:
- side-by-side feature table
- pros/cons comparison
- AI-generated summary
- internal linking

Provide routing logic + template.

## Day 9 — Sponsored Results System

Implement sponsored listings in a ranking system.

Requirements:
- sponsored tools appear in separate block
- organic rankings remain unchanged
- clear label for compliance
- admin toggle control

Provide backend logic + UI example.

## Day 10 — User Auth System

Create a lightweight PHP user authentication system.

Features:
- signup
- login
- logout
- password hashing
- session management
- favorite tools

Use secure best practices.

## Day 11 — Insight Engine

Create a system that generates SEO insight pages automatically.

Examples:
- Best AI tools for marketing
- Tools like ChatGPT
- Best automation AI tools

Requirements:
- weekly generation
- stored as static content
- dynamic internal linking

## Day 12 — Consensus + Confidence Layer

Design a confidence scoring layer for tool rankings.

Output:
- `confidence_score` (0–100)
- `consensus_reason` text

Factors:
- feature completeness
- update frequency
- evaluation stability

Generate PHP calculation script.

## Day 13 — Trust & Governance

Generate professional methodology pages explaining:

- how rankings work
- how sponsorship works
- evaluation methodology
- bias prevention

Write authoritative content suitable for a tech intelligence platform.

## Day 14 — Performance Optimization

Audit a PHP AI directory platform for performance.

Provide:
- caching strategy
- database indexing improvements
- query optimization
- LiteSpeed configuration
- image optimization plan

Target: support 100K users.

## Day 15 — Launch Automation

Prepare a PHP website for production launch.

Generate:
- `sitemap.xml`
- `robots.txt`
- meta tag automation
- structured data schema
- internal linking strategy
- launch checklist

## How to Use This Pack (Critical)

Daily workflow:
1. Paste prompt.
2. Generate code.
3. Implement.
4. Test locally.
5. Fix with follow-up prompts.
6. Move to next day.
