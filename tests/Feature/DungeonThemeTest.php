<?php

namespace Tests\Feature;

use Tests\TestCase;

class DungeonThemeTest extends TestCase
{
    private string $cssPath;

    private string $jsPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cssPath = resource_path('css/app.css');
        $this->jsPath = resource_path('js/Utils/gridMath.js');
    }

    public function test_css_defines_all_dungeon_theme_variables(): void
    {
        $css = file_get_contents($this->cssPath);

        $expectedVariables = [
            '--dungeon-grid-bg',
            '--dungeon-wall',
            '--dungeon-floor',
            '--dungeon-grid-line',
            '--dungeon-hover-overlay',
            '--dungeon-valid',
            '--dungeon-invalid',
            '--dungeon-valid-placement',
            '--dungeon-invalid-placement',
            '--dungeon-valid-bg',
            '--dungeon-invalid-bg',
        ];

        foreach ($expectedVariables as $variable) {
            $this->assertStringContainsString($variable, $css, "Missing CSS variable: {$variable}");
        }
    }

    public function test_css_defines_dark_mode_dungeon_overrides(): void
    {
        $css = file_get_contents($this->cssPath);

        $this->assertMatchesRegularExpression(
            '/\.dark\s*\{[^}]*--dungeon-wall/',
            $css,
            'Dark mode should override --dungeon-wall'
        );

        $this->assertMatchesRegularExpression(
            '/\.dark\s*\{[^}]*--dungeon-floor/',
            $css,
            'Dark mode should override --dungeon-floor'
        );

        $this->assertMatchesRegularExpression(
            '/\.dark\s*\{[^}]*--dungeon-grid-bg/',
            $css,
            'Dark mode should override --dungeon-grid-bg'
        );
    }

    public function test_css_defines_all_theme_classes(): void
    {
        $css = file_get_contents($this->cssPath);

        $themes = [
            'dungeon-theme-cavern',
            'dungeon-theme-inferno',
            'dungeon-theme-forest',
            'dungeon-theme-ice',
        ];

        foreach ($themes as $theme) {
            $this->assertStringContainsString(".{$theme}", $css, "Missing theme class: .{$theme}");
        }
    }

    public function test_each_theme_has_dark_mode_variant(): void
    {
        $css = file_get_contents($this->cssPath);

        $themes = [
            'dungeon-theme-cavern',
            'dungeon-theme-inferno',
            'dungeon-theme-forest',
            'dungeon-theme-ice',
        ];

        foreach ($themes as $theme) {
            $this->assertStringContainsString(
                ".dark .{$theme}",
                $css,
                "Missing dark mode variant for: .{$theme}"
            );
        }
    }

    public function test_gridmath_colors_use_css_variables(): void
    {
        $js = file_get_contents($this->jsPath);

        $this->assertStringNotContainsString(
            'rgb(55 65 81)',
            $js,
            'COLORS should not contain hardcoded wall RGB values'
        );

        $this->assertStringNotContainsString(
            'rgb(254 243 199)',
            $js,
            'COLORS should not contain hardcoded floor RGB values'
        );

        $this->assertStringContainsString(
            'var(--dungeon-wall)',
            $js,
            'COLORS.wall should reference CSS variable'
        );

        $this->assertStringContainsString(
            'var(--dungeon-floor)',
            $js,
            'COLORS.floor should reference CSS variable'
        );
    }

    public function test_gridmath_exports_dungeon_themes_list(): void
    {
        $js = file_get_contents($this->jsPath);

        $this->assertStringContainsString('DUNGEON_THEMES', $js, 'gridMath should export DUNGEON_THEMES');
        $this->assertStringContainsString('classic', $js);
        $this->assertStringContainsString('cavern', $js);
        $this->assertStringContainsString('inferno', $js);
        $this->assertStringContainsString('forest', $js);
        $this->assertStringContainsString('ice', $js);
    }

    public function test_no_hardcoded_rgb_values_remain_in_colors_object(): void
    {
        $js = file_get_contents($this->jsPath);

        // Extract the COLORS object block
        preg_match('/export const COLORS = \{([^}]+)\}/', $js, $matches);
        $this->assertNotEmpty($matches, 'Could not find COLORS object in gridMath.js');

        $colorsBlock = $matches[1];

        $this->assertDoesNotMatchRegularExpression(
            '/rgb\(/',
            $colorsBlock,
            'COLORS object should not contain any hardcoded rgb() values'
        );

        $this->assertDoesNotMatchRegularExpression(
            '/rgba\(/',
            $colorsBlock,
            'COLORS object should not contain any hardcoded rgba() values'
        );
    }
}
