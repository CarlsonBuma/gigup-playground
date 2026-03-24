<?php

namespace App\Enums;

/**
 * -------------------------------------------------------------------------
 *  App Access Tokens (Enum‑Based Access Control)
 * -------------------------------------------------------------------------
 *  Central registry for all static access tokens used by the application.
 *  Each token is defined as an Enum case and includes configuration such as:
 *      • access level
 *      • storage limits
 *      • usage quantity
 *      • expiration rules
 *      • global activation state
 *
 *  This Enum acts as the authoritative source of truth for token policies.
 *
 *  Related:
 *      Model: /app/Models/UserAccess.php
 *      Enum:  /app/Enums/AccessTokens.php
 *
 * -------------------------------------------------------------------------
 *  Access Control Architecture
 * -------------------------------------------------------------------------
 *  AccessTokens defines all system‑wide tokens that can be issued to users.
 *  These tokens unlock specific features or permissions within the app.
 *
 *  A token is considered valid only when:
 *      • It exists as an Enum case
 *      • Its configuration has 'is_active' = true
 *      • (Optional) It satisfies access‑level requirements
 *
 *  Enum configuration ALWAYS overrides database entries.
 *  If a token is disabled in the Enum, it is invalid globally.
 *
 * -------------------------------------------------------------------------
 *  1. Client Access Initialization
 * -------------------------------------------------------------------------
 *  Entrypoint: /app/Http/Controllers/User/UserAccessController.php
 *
 *  - Clients can request or view their available access tokens.
 *  - Only tokens with:
 *        'is_active' => true
 *    are returned as valid options.
 *  - Token availability is determined exclusively by Enum configuration.
 *
 * -------------------------------------------------------------------------
 *  2. Token‑Based Access Enforcement
 * -------------------------------------------------------------------------
 *  The Enum defines all token policies used by middleware and controllers.
 *  Developers may freely add new tokens by defining additional Enum cases.
 *
 *  Example:
 *      AccessTokens::ADMIN
 *      AccessTokens::EDITOR
 *      AccessTokens::VIEWER
 *
 *  Middleware validates access by combining:
 *      • Enum validation (token exists + is active)
 *      • Database validation (user owns a valid token instance)
 *
 * -------------------------------------------------------------------------
 *  Notes
 * -------------------------------------------------------------------------
 *  - Setting 'is_active' => false disables a token globally for all users.
 *  - Database tokens are ignored if the Enum marks them as inactive.
 *  - Access levels allow hierarchical control. Tokens can be filtered via:
 *        AccessTokens::listAppTokens($minLevel)
 *
 *  This Enum‑based approach ensures consistent, centralized access logic
 *  across middleware, controllers, and user‑management flows.
 *
 */
enum AccessTokens: string
{
    /**
     * ---------------------------------------------------------------------
     *  ADMIN Token
     * ---------------------------------------------------------------------
     *  Grants full administrative access to protected admin routes.
     *
     *  Used by:
     *      Middleware: /app/Http/Middleware/AccessAdmin.php
     *      Routes:     /routes/web/admin.php
     *
     *  Behavior:
     *      - Admins can issue tokens to other users.
     *      - Admin‑only operations require:
     *            AccessTokens::ADMIN (access_level = 1)
     *      - Validation is performed using:
     *            AccessTokens::fromToken($token)->isActive()
     *
     * @var string
     */
    case ADMIN = 'token-admin';
    // Additional tokens can be defined here...


    /**
     * Returns the configuration array for the token.
     * This defines all policies and limits associated with the token.
     *
     * @return array
     */
    public function config(): array
    {
        return match ($this) {
            self::ADMIN => [
                // Core configuration
                'id'            => 1,
                'token'         => $this->value,
                'about'         => 'Unrestricted app access.',
                
                // Policies
                'is_active'     => true,    // Global enable/disable
                'access_level'  => 1,       // Higher = more privileged
                'abilities'     => '*',     // Wildcard: full permissions

                // Optional policies
                'access_quantity' => 100,
                'storage_limit_gb' => 10,
                'expiration_date'  => null,
            ],

            // Additional token definitions...
        };
    }


    /**
     * Resolve a token string to its Enum case.
     * Returns null if the token does not exist or is inactive.
     *
     * @param string $token
     * @return self|null
     */
    public static function fromToken(string $token): ?self
    {
        return collect(self::cases())
            ->first(fn($case) => $case->value === $token && $case->isActive());
    }


    /**
     * Returns the token string only if the Enum case is active.
     *
     * @return string
     */
    public function getToken(): string
    {
        return $this->isActive() ? $this->value : '';
    }


    /**
     * Checks whether the token is globally active.
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->config()['is_active'] === true;
    }


    /**
     * Returns a list of token configurations where:
     *      - The token is active
     *      - The token's access level >= $minLevel
     *
     * @param int $minLevel
     * @return array
     */
    public static function listAppTokens(int $minLevel): array
    {
        return array_values(
            array_map(
                fn(self $token) => $token->config(),
                array_filter(self::cases(), function (self $token) use ($minLevel) {
                    $config = $token->config();

                    return ($config['is_active'] ?? false) === true
                        && ($config['access_level'] ?? 5) >= $minLevel;
                })
            )
        );
    }
}
