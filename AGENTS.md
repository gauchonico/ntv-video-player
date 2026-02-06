# AGENTS.md

This file provides guidance to WARP (warp.dev) when working with code in this repository.

## Project Overview

WordPress plugin for embedding NTV Uganda videos with custom player styling. Single-file plugin providing shortcodes for video, live TV, and audio stream embedding.

## Development Commands

```bash
# Validate PHP syntax
php -l ntv-video-player.php

# Test in local WordPress (if available via wp-cli)
wp plugin activate ntv-video-player
wp plugin deactivate ntv-video-player
```

No build step required - this is a single PHP file plugin.

## Architecture

**`ntv-video-player.php`** - Contains all plugin functionality:
- `ntv_custom_player_shortcode()` - Main shortcode handler for `[ntv_video]`, supports three embed types:
  - `type="video"` (default): Standard VOD via `vod.ntv.co.ug/embed?m={id}`
  - `type="live"`: Live TV stream via `vod.ntv.co.ug/embed?live=true`
  - `type="audio"`: HTML5 audio player for stream URLs
- `nmg_render_help_page()` - Admin help page under "NMG Player" menu
- `ntv_player_styles()` - Inline CSS injected into `wp_head`

## Shortcode Parameters

| Parameter | Required | Default | Notes |
|-----------|----------|---------|-------|
| `id` | Yes (video/audio) | - | Video ID or stream URL |
| `title` | No | "Watch Video" | Displayed in player header |
| `type` | No | "video" | One of: video, live, audio |

## Styling

- Brand color: `#e50914` (NTV red) - used for header accent border
- Dark theme: `#111` background, `#000` header
- Responsive 16:9 aspect ratio via padding-bottom technique

## WordPress Requirements

- WordPress 5.0+
- PHP 7.4+
- Uses: `add_shortcode`, `add_menu_page`, `add_action('wp_head')`
