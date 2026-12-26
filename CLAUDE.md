<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

# Project rules

## Git

1. Never work directly on `main`. Create one branch per feature or fix, branched from the latest `main`.
2. Name branches after the work in plain words, for example `login-page`.
3. Write commit messages in English: one short sentence that says what changed, for example `Add login page with form validation`. No prefixes such as `feat:` or `fix:`, and no empty words such as `done` or `update`.
4. When the work is finished, commit it and push it to its own branch.
5. Make sure the project builds and its tests pass, then merge the branch into `main` and push `main`.
6. After the merge succeeds, delete the branch, both local and remote. Never delete a branch that is not merged yet.
7. Never credit Claude or any other AI: not as author, committer or co-author. No `Co-Authored-By` lines, "Generated with" footers or session links in commits or pull requests. Use the git user already configured on this computer.
8. Never commit secrets, passwords or `.env` files.
9. Never force push to `main` or skip git hooks with `--no-verify`.

## Code

- Do not write comments in code. Use clear names instead.
- Group code by feature, and reuse existing code before adding new code.
