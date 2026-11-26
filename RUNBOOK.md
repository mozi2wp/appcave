# App Landing Theme — Execution Runbook

Nov 12, 2026 · @Mozayyan Abbas

## Which model to use

Use Opus 5.5 for the phases where a wrong decision spreads everywhere, and Sonnet 5.5 for the repetitive conversion work. This is my judgment of the task, not a benchmark result.

| Phase | Model | Reason |
| --- | --- | --- |
| 0 Setup | Sonnet 5.5 | Installing tools and scaffolding |
| 1 Tokens, 2 Frame | Opus 5.5 | `theme.json`, dark mode and templates are the foundation every pattern depends on |
| 3 Core sections, 4 Extra sections, 5 Download page | Sonnet 5.5 | About 30 patterns that follow the same recipe once the foundation exists; uses less of your limit |
| 6 Presets | Opus 5.5 for the variation files, Sonnet 5.5 for the extra patterns | Variations must reproduce two looks from tokens alone |
| 7 Plugin | Opus 5.5 | Data model, bindings, upload security |
| 8 Hardening | Opus 5.5 | Review against accessibility and WordPress.org rules needs the most care |

If you want one model only, use Opus 5.5 throughout and accept that you will reach limits sooner.

All commands below are for Windows PowerShell, because your linked computer runs Windows. The project folder used throughout is `C:\dev\app-landing-theme`.

## Step 1: One-time setup

Open PowerShell (Start menu, type "PowerShell", Enter) and install five tools. Skip any you already have.

### 1.1 Install Git, Node.js, GitHub CLI and Docker Desktop

```
winget install --id Git.Git -e
winget install --id OpenJS.NodeJS.LTS -e
winget install --id GitHub.cli -e
winget install --id Docker.DockerDesktop -e
```

Docker Desktop runs the local WordPress site that phase 0 sets up. After installing, restart Windows, start Docker Desktop once from the Start menu and wait until it shows "Engine running".

### 1.2 Install Claude Code

```
irm https://claude.ai/install.ps1 | iex
```

### 1.3 Close PowerShell, open it again, and check everything

```
git --version
node --version
gh --version
docker --version
claude --version
```

Each line must print a version number. If `claude` is not found, run `claude doctor` after reopening the terminal, or see the [Claude Code setup page](https://code.claude.com/docs/en/setup).

### 1.4 Tell Git who you are

```
git config --global user.name "Mozi"
git config --global user.email "YOUR-GITHUB-EMAIL"
git config --global init.defaultBranch main
```

### 1.5 Sign in to GitHub

```
gh auth login
```

Choose GitHub.com, HTTPS, "Yes" to authenticate Git, and "Login with a web browser".

## Step 2: Create the repo and add the plan

The repo is what lets any Claude account continue the work, so the plan, the design files and a progress log all live in it.

### 2.1 Download the two inputs

1. Open the [build plan](https://claude.ai/artifact/8Ku9b9S8tcHugJrBQ91V6m), open the menu under its name, choose Export, then Markdown. It saves to `C:\Users\YOUR-WINDOWS-USER\Downloads`.
2. Download `design.zip` from this chat. It holds the seven design files and `canvas.json` in a `design` folder.

### 2.2 Create the folder and move the files in

```
New-Item -ItemType Directory -Force -Path C:\dev\app-landing-theme
Set-Location C:\dev\app-landing-theme
Move-Item "$env:USERPROFILE\Downloads\App Landing WordPress Theme*.md" C:\dev\app-landing-theme\PLAN.md
Expand-Archive "$env:USERPROFILE\Downloads\design.zip" -DestinationPath C:\dev\app-landing-theme
```

### 2.3 Create the progress log

```
@'
# Progress notes

## Current state
- Phase: 0 (not started)
- Last completed task: none
- Next task: Phase 0 setup

## Decisions
- Theme name / slug / text domain: NOT DECIDED
- Plugin name / slug: NOT DECIDED

## Findings

## Open issues
'@ | Set-Content -Encoding utf8 C:\dev\app-landing-theme\NOTES.md
```

### 2.4 Create the standing instructions Claude Code reads on every start

```
@'
# Project rules

- PLAN.md is the plan. NOTES.md is the progress log. Read both before doing anything.
- Work on one phase at a time, the one named under "Current state" in NOTES.md.
- The design source is in design/. Read the relevant .dc.html files in full before writing code.
- After every finished task: update "Current state" in NOTES.md, then git add -A, git commit, git push.
- Never leave more than one task uncommitted. Another session may take over at any moment.
- Do not guess the theme or plugin name. If NOTES.md says NOT DECIDED, stop and ask.
- Do not edit PLAN.md unless asked.
'@ | Set-Content -Encoding utf8 C:\dev\app-landing-theme\CLAUDE.md
```

### 2.5 Create .gitignore

```
@'
node_modules/
vendor/
*.zip
*.log
.env
test-results/
'@ | Set-Content -Encoding utf8 C:\dev\app-landing-theme\.gitignore
```

### 2.6 Commit and upload to GitHub

```
Set-Location C:\dev\app-landing-theme
git init
git add -A
git commit -m "Add build plan, design files and project rules"
gh repo create app-landing-theme --private --source . --remote origin --push
```

### 2.7 Check the result

```
git status
gh repo view --web
```

`git status` must say "nothing to commit". The browser page must show `PLAN.md`, `NOTES.md`, `CLAUDE.md`, `.gitignore` and the `design` folder with eight files.

### 2.8 Decide the names

Before phase 1, open `C:\dev\app-landing-theme\NOTES.md` in an editor and replace both NOT DECIDED lines with your chosen theme and plugin names. Then commit:

```
git add -A
git commit -m "Record theme and plugin names"
git push
```

## Step 3: Run the plan, one phase per session

Repeat this loop nine times, for phases 0 to 8. A fresh session per phase keeps each one focused and makes account switching easy.

### 3.1 Start Claude Code in the repo with the phase's model

```
Set-Location C:\dev\app-landing-theme
claude --model sonnet
```

Use `claude --model opus` for the Opus phases. The first start asks you to sign in through the browser. Inside Claude Code, type `/model` to confirm the session is on Sonnet 5.5 or Opus 5.5 and pick it from the list if not.

### 3.2 Paste the phase prompt

Change the number each time:

```
Read PLAN.md, NOTES.md and CLAUDE.md. Carry out phase 0 only. Read the design files that phase needs in full first. Commit and push after every finished task. Finish by running the phase's "Done when" checks and writing the results, open issues and the next task into NOTES.md.
```

Claude Code asks before running commands or editing files. Approve them, or choose "always allow" for the ones you trust, such as `git` and `npm`.

### 3.3 What phase 0 produces

Phase 0 creates the local WordPress site with wp-env, which needs Docker Desktop running. When it finishes, the site is at `http://localhost:8888` and the admin is at `http://localhost:8888/wp-admin` with user `admin` and password `password`. These are wp-env's defaults; if they differ, phase 0 records the real values in `NOTES.md`.

### 3.4 Review before moving on

```
git log --oneline -15
git status
Get-Content C:\dev\app-landing-theme\NOTES.md
```

Open the site in a browser and compare it with the artboard for that phase in the [design canvas](https://claude.ai/code/artifact/821a89d7-edc9-4ee9-a40f-74d21fb0f7c1). If something is off, tell Claude Code what differs in the same session and let it fix and commit.

### 3.5 End the session and start the next phase

Type `/exit`, then repeat from 3.1 with the next phase number and its model.

### 3.6 If a session stops halfway

To continue the same conversation on the same account:

```
Set-Location C:\dev\app-landing-theme
claude --continue
```

To continue in a new conversation, on any account, start normally and paste:

```
Read PLAN.md, NOTES.md and CLAUDE.md. A previous session stopped partway. Run git status and git diff to see uncommitted work, then continue the current phase from the next task in NOTES.md.
```

## Step 4: Switch Claude accounts when a limit is reached

Give each account its own Claude Code configuration folder and a short command to start it. Claude Code supports this through the `CLAUDE_CONFIG_DIR` variable: each folder keeps its own login, settings and session history ([authentication docs](https://code.claude.com/docs/en/authentication)).

Because session history is per account, the second account cannot see the first account's conversation. The handover happens through the repo: `PLAN.md`, `NOTES.md` and the commits.

### 4.1 Create the PowerShell profile file

```
Set-ExecutionPolicy -Scope CurrentUser -ExecutionPolicy RemoteSigned
if (!(Test-Path $PROFILE)) { New-Item -ItemType File -Force -Path $PROFILE }
notepad $PROFILE
```

### 4.2 Paste these lines into Notepad, save and close

```
function claude-a { $env:CLAUDE_CONFIG_DIR = "$env:USERPROFILE\.claude-account-a"; claude @args }
function claude-b { $env:CLAUDE_CONFIG_DIR = "$env:USERPROFILE\.claude-account-b"; claude @args }
```

Add a `claude-c` line in the same way for a third account. The folders resolve to `C:\Users\YOUR-WINDOWS-USER\.claude-account-a` and `C:\Users\YOUR-WINDOWS-USER\.claude-account-b`.

### 4.3 Sign each account in once

Close PowerShell and open it again. Then:

```
Set-Location C:\dev\app-landing-theme
claude-a
```

Sign in with the first account in the browser, then type `/exit`. Before the next command, sign out of claude.ai in your browser or use a private window, so the second login does not reuse the first account.

```
claude-b
```

Sign in with the second account, then `/exit`.

### 4.4 Check which account a terminal is using

```
claude auth status --text
```

Inside a session, `/status` shows the same.

### 4.5 Daily use

Use `claude-a` or `claude-b` wherever Step 3 says `claude`. Model flags still work:

```
Set-Location C:\dev\app-landing-theme
claude-a --model opus
```

### 4.6 When account A reaches its limit

1. Claude Code shows a limit message with the reset time. Type `/exit`.
2. Save whatever is on disk, in the same PowerShell window:

```
Set-Location C:\dev\app-landing-theme
git add -A
git commit -m "WIP: handover at usage limit"
git push
```

3. Start account B with the same model and paste the takeover prompt from step 3.6:

```
claude-b --model opus
```

4. When B reaches its limit, do the same and go back to `claude-a` once its limit has reset.

The rule in `CLAUDE.md` to commit after every task means at most one task is ever half-finished at a handover.

### 4.7 Things to know

- Each account must be your own, with its own subscription. Anthropic's terms do not allow sharing an account with other people. I have not checked what the terms say about one person rotating several accounts to extend limits, so read the [usage policy and terms](https://www.anthropic.com/legal/consumer-terms) before relying on this.
- A higher plan on one account, or extra usage billed on that account, avoids switching altogether.
- Run only one account on the repo at a time. Two sessions editing the same folder will overwrite each other.
- The plain `claude` command keeps using the default folder `C:\Users\YOUR-WINDOWS-USER\.claude`. In a terminal where you already ran `claude-a` or `claude-b`, plain `claude` stays on that account until you close the window.

## Step 5: Finish and submit

Phase 8 ends with two zip files, one for the theme and one for the plugin. `.gitignore` keeps zip files out of the repo, so they stay on your computer only.

1. Confirm the last state:

```
Set-Location C:\dev\app-landing-theme
git status
Get-Content C:\dev\app-landing-theme\NOTES.md
```

2. Install each zip on a clean WordPress site and click through all six demo pages in light and dark mode yourself. Automated checks do not replace this.
3. Submit the theme at [wordpress.org/themes/upload](https://wordpress.org/themes/upload/) and the plugin at [wordpress.org/plugins/developers/add](https://wordpress.org/plugins/developers/add/), signed in with your WordPress.org account.
4. Tag the release:

```
git tag v1.0.0
git push origin v1.0.0
```

Review feedback from WordPress.org goes into `NOTES.md` under "Open issues", and you run one more Claude Code session with the prompt "Read PLAN.md and NOTES.md and fix the open issues from the WordPress.org review."
