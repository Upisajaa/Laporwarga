# Claude Code ToolBox — MCP & Skills awareness

_Generated: 2026-12-18T09:22:38.686Z_

## How to use this report

- **Saved copy:** This file is **`.claude/cloude-code-toolbox-mcp-skills-awareness.md`** — refreshed whenever the toolbox runs an MCP & Skills scan (including on workspace open when auto-scan is enabled). It is meant for **Claude Code workspace context** together with `CLAUDE.md` (which gets a shorter replaceable summary when auto-merge is on).
- **MCP:** Lists **configured** servers from Claude Code config (`~/.claude.json` for user scope, `.mcp.json` for project scope). Use `/mcp` in the Claude Code panel to connect servers for your session.
- **Skills:** **On-disk** folders with `SKILL.md`. Claude Code does not auto-load them; attach `SKILL.md` or paths in chat when useful.
- **Task routing:** When the user’s request matches a server’s purpose (e.g. Confluence → Confluence/Atlassian MCP), prefer that **server id** from the tables below.

---

## MCP — workspace

Workspace `mcp.json` _(folder: laporwarga_laravel)_

- **c:\laragon\www\laporwarga_laravel\.mcp.json** — _File exists — servers defined_

| Server id | Kind | Detail |
|-----------|------|--------|
| laravel-boost | stdio | php artisan boost:mcp |

## MCP — user profile

- **C:\Users\ASUS\.claude.json** — _File exists — no servers defined_

_No active user-scoped servers in mcp.json._

## Skills (local `SKILL.md` folders)

### Project-scoped

- **deploying-to-cloud** — `c:\laragon\www\laporwarga_laravel\.claude\skills\deploying-to-cloud`
  - Deploys and manages applications on Laravel Cloud using the `cloud` CLI: Laravel and Symfony, Node.js, Bun and Deno (Next.js, Nuxt, Express, Hono), Python (Django, FastAPI, Flask), Go, Ruby (Rails) and Rust. Use when the

- **infer-conventions** — `c:\laragon\www\laporwarga_laravel\.claude\skills\infer-conventions`
  - Use this skill to analyze how a Laravel application is actually written and record its conventions as shared rules. Trigger when the user wants to detect, infer, document, or standardize project conventions or coding sty

- **laravel-best-practices** — `c:\laragon\www\laporwarga_laravel\.claude\skills\laravel-best-practices`
  - Apply this skill whenever writing, reviewing, or refactoring Laravel PHP code. This includes creating or modifying controllers, models, migrations, form requests, policies, jobs, scheduled commands, service classes, and 

- **tailwindcss-development** — `c:\laragon\www\laporwarga_laravel\.claude\skills\tailwindcss-development`
  - Always invoke when the user's message includes 'tailwind' in any form. Also invoke for: building responsive grid layouts (multi-column card grids, product grids), flex/grid page structures (dashboards with sidebars, fixe

- **testing-best-practices** — `c:\laragon\www\laporwarga_laravel\.claude\skills\testing-best-practices`
  - Laravel test design and review. Use when selecting coverage, naming or structuring tests, choosing assertions or test data, isolating dependencies, testing HTTP or security boundaries, improving suite performance, or rev

### User-scoped

_None found._

---

## Suggested next steps

- **MCP:** Use this extension’s hub **MCP** tab, or `claude mcp list` in the terminal. In Claude Code, use `/mcp` to connect servers for the session.
- **Edit config:** Open `~/.claude.json` (user MCP) or `<workspace>/.mcp.json` (project MCP) via the extension commands.
- **Refresh this report:** run **Intelligence — scan MCP & Skills awareness** again after changing MCP config or adding skills.

_Report from Claude Code ToolBox extension._
