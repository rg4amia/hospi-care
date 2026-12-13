# Graph Report - hospicare (2026-12-12)

## Corpus Check

- 154 files · ~29,888 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary

- 841 nodes · 1596 edges · 83 communities (48 shown, 35 thin omitted)
- Extraction: 100% EXTRACTED · 0% INFERRED · 0% AMBIGUOUS · INFERRED: 7 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)

- utils.ts
- composer.json
- scripts
- package.json
- index.ts
- use-appearance.tsx
- User
- TestCase
- sidebar.tsx
- cn
- app-header.tsx
- dropdown-menu.tsx
- FortifyServiceProvider.php
- ProfileController.php
- compilerOptions
- two-factor-recovery-codes.tsx
- Chisel
- Illuminate\Http\Request
- components.json
- 0001_01_01_000000_create_users_table.php
- app-sidebar.tsx
- PasswordValidationRules.php
- layout.tsx
- EmailVerificationTest
- Laravel\Fortify\Features
- auth.ts
- ProfileValidationRules.php
- user-info.tsx
- ProfileUpdateRequest
- dependencies
- UserFactory
- AuthenticationTest
- toggle-group.tsx
- PasswordResetTest
- ResetUserPassword.php
- logging.php
- DatabaseSeeder.php
- placeholder-pattern.tsx
- console.php
- icon.tsx
- clsx
- concurrently
- @inertiajs/react
- @inertiajs/vite
- input-otp
- @laravel/passkeys
- laravel-vite-plugin
- lucide-react
- @radix-ui/react-avatar
- @radix-ui/react-checkbox
- @radix-ui/react-collapsible
- @radix-ui/react-dialog
- @radix-ui/react-dropdown-menu
- @radix-ui/react-label
- @radix-ui/react-navigation-menu
- @radix-ui/react-slot
- @radix-ui/react-toggle
- @radix-ui/react-toggle-group
- @radix-ui/react-tooltip
- react
- react-dom
- sonner
- tailwind-merge
- tailwindcss
- @tailwindcss/vite
- tw-animate-css
- @types/react
- @types/react-dom
- vite
- @vitejs/plugin-react

## God Nodes (most connected - your core abstractions)

1. `cn()` - 127 edges
2. `User` - 60 edges
3. `TestCase` - 27 edges
4. `Button()` - 22 edges
5. `InputError()` - 14 edges
6. `compilerOptions` - 14 edges
7. `scripts` - 13 edges
8. `useAppearance()` - 12 edges
9. `Input()` - 11 edges
10. `Label()` - 11 edges

## Surprising Connections (you probably didn't know these)

- `BreadcrumbEllipsis()` --calls--> `cn()` [EXTRACTED]
  resources/js/components/ui/breadcrumb.tsx → resources/js/lib/utils.ts
- `CardFooter()` --calls--> `cn()` [EXTRACTED]
  resources/js/components/ui/card.tsx → resources/js/lib/utils.ts
- `DialogOverlay()` --calls--> `cn()` [EXTRACTED]
  resources/js/components/ui/dialog.tsx → resources/js/lib/utils.ts
- `DropdownMenuCheckboxItem()` --calls--> `cn()` [EXTRACTED]
  resources/js/components/ui/dropdown-menu.tsx → resources/js/lib/utils.ts
- `DropdownMenuRadioItem()` --calls--> `cn()` [EXTRACTED]
  resources/js/components/ui/dropdown-menu.tsx → resources/js/lib/utils.ts

## Import Cycles

- None detected.

## Communities (83 total, 35 thin omitted)

### Community 0 - "utils.ts"

Cohesion: 0.07
Nodes (45): DeleteUser(), Heading(), InputError(), ManagePasskeys(), Props, ManageTwoFactor(), Props, PasskeyItem() (+37 more)

### Community 1 - "composer.json"

Cohesion: 0.05
Nodes (43): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+35 more)

### Community 2 - "scripts"

Cohesion: 0.05
Nodes (44): extra, laravel, post-create-project, dont-discover, installer, scripts, ci:check, dev (+36 more)

### Community 3 - "package.json"

Cohesion: 0.05
Nodes (36): @laravel/multiplex, @laravel/vite-plugin-wayfinder, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, oxc-transform-react, devDependencies, @laravel/vite-plugin-wayfinder, oxc-transform-react (+28 more)

### Community 4 - "index.ts"

Cohesion: 0.10
Nodes (21): AppContent(), Props, AppShell(), Props, AppSidebar(), AppSidebarHeader(), Breadcrumbs(), Breadcrumb() (+13 more)

### Community 5 - "use-appearance.tsx"

Cohesion: 0.10
Nodes (25): AppearanceToggleTab(), TwoFactorSetupStep(), Toaster(), Appearance, applyTheme(), getStoredAppearance(), handleSystemThemeChange(), initializeTheme() (+17 more)

### Community 6 - "User"

Cohesion: 0.11
Nodes (13): User, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Illuminate\Support\Carbon (+5 more)

### Community 7 - "TestCase"

Cohesion: 0.12
Nodes (9): Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, PasswordConfirmationTest, RegistrationTest, TwoFactorChallengeTest, DashboardTest, ExampleTest, TestCase (+1 more)

### Community 8 - "sidebar.tsx"

Cohesion: 0.11
Nodes (23): NavUser(), SheetDescription(), Sidebar(), SidebarContext, SidebarGroupAction(), SidebarInput(), SidebarInset(), SidebarMenuAction() (+15 more)

### Community 9 - "cn"

Cohesion: 0.14
Nodes (19): Badge(), badgeVariants, NavigationMenu(), NavigationMenuContent(), NavigationMenuIndicator(), NavigationMenuItem(), NavigationMenuLink(), NavigationMenuList() (+11 more)

### Community 10 - "app-header.tsx"

Cohesion: 0.13
Nodes (16): mainNavItems, Props, rightNavItems, AppLogo(), AppLogoIcon(), Sheet(), SheetContent(), SheetFooter() (+8 more)

### Community 11 - "dropdown-menu.tsx"

Cohesion: 0.13
Nodes (16): DropdownMenu(), DropdownMenuCheckboxItem(), DropdownMenuContent(), DropdownMenuGroup(), DropdownMenuItem(), DropdownMenuLabel(), DropdownMenuRadioItem(), DropdownMenuSeparator() (+8 more)

### Community 12 - "FortifyServiceProvider.php"

Cohesion: 0.14
Nodes (9): AppServiceProvider, FortifyServiceProvider, Carbon\CarbonImmutable, Illuminate\Cache\RateLimiting\Limit, Illuminate\Support\Facades\Date, Illuminate\Support\Facades\DB, Illuminate\Support\ServiceProvider, Illuminate\Validation\Rules\Password (+1 more)

### Community 13 - "ProfileController.php"

Cohesion: 0.17
Nodes (9): Controller, ProfileController, SecurityController, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Auth, Illuminate\Support\Facades\Route, Inertia\Inertia (+1 more)

### Community 14 - "compilerOptions"

Cohesion: 0.11
Nodes (18): resources/js/**/\*.d.ts, resources/js/**/_.ts, resources/js/\*\*/_.tsx, compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules (+10 more)

### Community 15 - "two-factor-recovery-codes.tsx"

Cohesion: 0.19
Nodes (13): AlertError(), Props, TwoFactorRecoveryCodes(), Alert(), AlertDescription(), AlertTitle(), alertVariants, Card() (+5 more)

### Community 16 - "Chisel"

Cohesion: 0.19
Nodes (10): InstallFeaturesCommand, Chisel, chiselRemoveNpmPackages(), chiselSkipsNode(), Illuminate\Console\Command, Laravel\Chisel\Chisel, Laravel\Chisel\Question, Laravel\Chisel\Script (+2 more)

### Community 17 - "Illuminate\Http\Request"

Cohesion: 0.17
Nodes (11): HandleAppearance, HandleInertiaRequests, Closure, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets, Illuminate\Http\Request (+3 more)

### Community 18 - "components.json"

Cohesion: 0.11
Nodes (17): aliases, components, hooks, lib, ui, utils, iconLibrary, rsc (+9 more)

### Community 19 - "0001_01_01_000000_create_users_table.php"

Cohesion: 0.16
Nodes (3): Illuminate\Database\Migrations\Migration, Illuminate\Database\Schema\Blueprint, Illuminate\Support\Facades\Schema

### Community 20 - "app-sidebar.tsx"

Cohesion: 0.18
Nodes (14): footerNavItems, mainNavItems, NavFooter(), NavMain(), SidebarContent(), SidebarFooter(), SidebarGroup(), SidebarGroupContent() (+6 more)

### Community 21 - "PasswordValidationRules.php"

Cohesion: 0.23
Nodes (6): PasswordUpdateRequest, ProfileDeleteRequest, TwoFactorAuthenticationRequest, Illuminate\Contracts\Validation\ValidationRule, Illuminate\Foundation\Http\FormRequest, Laravel\Fortify\InteractsWithTwoFactorState

### Community 22 - "layout.tsx"

Cohesion: 0.22
Nodes (11): AppHeader(), Separator(), IsCurrentOrParentUrlFn, IsCurrentUrlFn, useCurrentUrl(), UseCurrentUrlReturn, WhenCurrentUrlFn, SettingsLayout() (+3 more)

### Community 23 - "EmailVerificationTest"

Cohesion: 0.15
Nodes (4): Illuminate\Auth\Events\Verified, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\URL, EmailVerificationTest

### Community 24 - "Laravel\Fortify\Features"

Cohesion: 0.18
Nodes (5): Illuminate\Auth\Notifications\ResetPassword, Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Support\Facades\Notification, Laravel\Fortify\Features, VerificationNotificationTest

### Community 25 - "auth.ts"

Cohesion: 0.22
Nodes (9): Auth, Passkey, TwoFactorSecretKey, TwoFactorSetupData, User, InertiaConfig, @inertiajs/core, InputHTMLAttributes (+1 more)

### Community 26 - "ProfileValidationRules.php"

Cohesion: 0.29
Nodes (7): CreateNewUser, emailRules(), nameRules(), profileRules(), Illuminate\Validation\Rule, Illuminate\Validation\Rules\Unique, Laravel\Fortify\Contracts\CreatesNewUsers

### Community 27 - "user-info.tsx"

Cohesion: 0.33
Nodes (7): Avatar(), AvatarFallback(), AvatarImage(), UserInfo(), getInitial(), GetInitialsFn, useInitials()

### Community 28 - "ProfileUpdateRequest"

Cohesion: 0.22
Nodes (3): ProfileUpdateRequest, Illuminate\Support\Str, Pdo\Mysql

### Community 29 - "dependencies"

Cohesion: 0.22
Nodes (9): class-variance-authority, dependencies, class-variance-authority, @radix-ui/react-select, @radix-ui/react-separator, typescript, @radix-ui/react-select, @radix-ui/react-separator (+1 more)

### Community 30 - "UserFactory"

Cohesion: 0.31
Nodes (4): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Facades\Hash, static

### Community 32 - "toggle-group.tsx"

Cohesion: 0.43
Nodes (5): ToggleGroup(), ToggleGroupContext, ToggleGroupItem(), Toggle(), toggleVariants

### Community 34 - "ResetUserPassword.php"

Cohesion: 0.50
Nodes (3): ResetUserPassword, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 35 - "logging.php"

Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

### Community 36 - "DatabaseSeeder.php"

Cohesion: 0.60
Nodes (3): DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder

## Knowledge Gaps

- **187 isolated node(s):** `$schema`, `style`, `rsc`, `tsx`, `config` (+182 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **35 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions

_Questions this graph is uniquely positioned to answer:_

- **Why does `cn()` connect `cn` to `utils.ts`, `toggle-group.tsx`, `index.ts`, `use-appearance.tsx`, `sidebar.tsx`, `app-header.tsx`, `dropdown-menu.tsx`, `two-factor-recovery-codes.tsx`, `app-sidebar.tsx`, `layout.tsx`, `user-info.tsx`?**
  _High betweenness centrality (0.071) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `PasswordResetTest`, `ResetUserPassword.php`, `DatabaseSeeder.php`, `TestCase`, `EmailVerificationTest`, `Laravel\Fortify\Features`, `ProfileValidationRules.php`, `UserFactory`, `AuthenticationTest`?**
  _High betweenness centrality (0.030) - this node is a cross-community bridge._
- **Why does `dependencies` connect `dependencies` to `package.json`, `clsx`, `concurrently`, `@inertiajs/react`, `@inertiajs/vite`, `input-otp`, `@laravel/passkeys`, `laravel-vite-plugin`, `lucide-react`, `@radix-ui/react-avatar`, `@radix-ui/react-checkbox`, `@radix-ui/react-collapsible`, `@radix-ui/react-dialog`, `@radix-ui/react-dropdown-menu`, `@radix-ui/react-label`, `@radix-ui/react-navigation-menu`, `@radix-ui/react-slot`, `@radix-ui/react-toggle`, `@radix-ui/react-toggle-group`, `@radix-ui/react-tooltip`, `react`, `react-dom`, `sonner`, `tailwind-merge`, `tailwindcss`, `@tailwindcss/vite`, `tw-animate-css`, `@types/react`, `@types/react-dom`, `vite`, `@vitejs/plugin-react`?**
  _High betweenness centrality (0.014) - this node is a cross-community bridge._
- **What connects `$schema`, `style`, `rsc` to the rest of the system?**
  _187 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `utils.ts` be split into smaller, more focused modules?**
  _Cohesion score 0.06896551724137931 - nodes in this community are weakly interconnected._
- **Should `composer.json` be split into smaller, more focused modules?**
  _Cohesion score 0.045454545454545456 - nodes in this community are weakly interconnected._
- **Should `scripts` be split into smaller, more focused modules?**
  _Cohesion score 0.04756871035940803 - nodes in this community are weakly interconnected._
