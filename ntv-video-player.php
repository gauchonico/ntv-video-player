<?php
/**
 * Plugin Name: My Custom NTV Video Player
 * Description: Securely embeds NTV videos with a beautified header and custom titles.
 * Version: 1.1
 * Author: Your Name
 */

// 1. Create the Shortcode with 'title' attribute
function ntv_custom_player_shortcode($atts) {
    // We set 'title' to have a default value in case you forget to add one
    $a = shortcode_atts(array(
        'id'     => '',
        'title'  => 'Watch Video',
        'type'   => 'video', // 'video', 'live', 'audio', or 'radio'
        'logo'   => '',      // Station logo URL (for radio)
        'bg'     => '',      // Background color (for radio)
        'accent' => '',      // Accent color (for radio)
    ), $atts);

    // Handle Live TV Stream
    if ($a['type'] === 'live') {
        // If an ID is provided, use it; otherwise use default live stream
        if (!empty($a['id'])) {
            $live_url = "https://vod.ntv.co.ug/embed?m=" . esc_attr($a['id']);
        } else {
            $live_url = "https://vod.ntv.co.ug/embed?live=true";
        }
        $output = '
        <div class="custom-video-wrapper">
            <div class="video-header">
                <span class="video-title-text">' . esc_html($a['title']) . '</span>
            </div>
            <div class="video-body">
                <iframe 
                    src="' . esc_url($live_url) . '" 
                    frameborder="0" 
                    allowfullscreen 
                    referrerpolicy="no-referrer-when-downgrade"
                    sandbox="allow-scripts allow-same-origin allow-presentation allow-forms">
                </iframe>
            </div>
            <div class="video-footer">
                <span>Powered by: Nation Media Group</span>
            </div>
        </div>';
        return $output;
    }

    // Handle Radio Stream (enhanced player)
    if ($a['type'] === 'radio') {
        if (empty($a['id'])) {
            return '<p style="color:red; font-weight:bold;">[Error: Stream URL is missing. Please provide the stream URL in the id attribute.]</p>';
        }
        
        $stream_url = esc_url($a['id']);
        $player_id = 'nmg-radio-' . uniqid();
        $logo = !empty($a['logo']) ? esc_url($a['logo']) : '';
        $bg_color = !empty($a['bg']) ? esc_attr($a['bg']) : '#1a1a2e';
        $accent_color = !empty($a['accent']) ? esc_attr($a['accent']) : '#e50914';
        
        $output = '
        <div class="nmg-radio-player" id="' . $player_id . '" style="--radio-bg: ' . $bg_color . '; --radio-accent: ' . $accent_color . ';">
            <div class="nmg-radio-inner">';
        
        if ($logo) {
            $output .= '<div class="nmg-radio-logo"><img src="' . $logo . '" alt="' . esc_attr($a['title']) . '"></div>';
        }
        
        $output .= '
                <div class="nmg-radio-info">
                    <span class="nmg-radio-title">' . esc_html($a['title']) . '</span>
                    <span class="nmg-radio-status">Click to play</span>
                </div>
                <div class="nmg-radio-controls">
                    <button class="nmg-radio-play" aria-label="Play">
                        <svg class="icon-play" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                        <svg class="icon-pause" viewBox="0 0 24 24" fill="currentColor" style="display:none;"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                        <svg class="icon-loading" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none;"><circle cx="12" cy="12" r="10" stroke-dasharray="32" stroke-dashoffset="12"><animateTransform attributeName="transform" type="rotate" from="0 12 12" to="360 12 12" dur="1s" repeatCount="indefinite"/></circle></svg>
                    </button>
                    <div class="nmg-radio-volume">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>
                        <input type="range" min="0" max="100" value="80" class="nmg-volume-slider">
                    </div>
                </div>
            </div>
            <audio preload="none">
                <source src="' . $stream_url . '" type="audio/mpeg">
            </audio>
        </div>';
        
        return $output;
    }

    // Handle Audio Stream (legacy - basic HTML5 player)
    if ($a['type'] === 'audio') {
        if (empty($a['id'])) {
            return '<p style="color:red; font-weight:bold;">[Error: Audio stream URL is missing. Please provide the stream URL in the id attribute.]</p>';
        }
        
        $stream_url = esc_url($a['id']);
        $output = '
        <div class="custom-video-wrapper custom-audio-wrapper">
            <div class="video-header">
                <span class="video-title-text">' . esc_html($a['title']) . '</span>
            </div>
            <div class="video-body audio-body">
                <audio controls preload="metadata" style="width: 100%;">
                    <source src="' . $stream_url . '" type="audio/mpeg">
                    <source src="' . $stream_url . '" type="audio/mp3">
                    <source src="' . $stream_url . '" type="application/x-mpegURL">
                    Your browser does not support the audio element.
                </audio>
            </div>
            <div class="video-footer">
                <span>Powered by: Nation Media Group</span>
            </div>
        </div>';
        return $output;
    }

    // Handle Standard Video (default behavior)
    if (empty($a['id'])) {
        return '<p style="color:red; font-weight:bold;">[Error: Video ID is missing]</p>';
    }

    $url = "https://vod.ntv.co.ug/embed?m=" . esc_attr($a['id']);

    // The HTML structure using the title you pass
    $output = '
    <div class="custom-video-wrapper">
        <div class="video-header">
            <span class="video-title-text">' . esc_html($a['title']) . '</span>
        </div>
        <div class="video-body">
            <iframe 
                src="' . esc_url($url) . '" 
                frameborder="0" 
                allowfullscreen 
                referrerpolicy="no-referrer-when-downgrade"
                sandbox="allow-scripts allow-same-origin allow-presentation allow-forms">
            </iframe>
        </div>
        <div class="video-footer">
            <span>Powered by: Nation Media Group</span>
        </div>
    </div>';

    return $output;
}
add_shortcode('ntv_video', 'ntv_custom_player_shortcode');

// 2. The Admin UI (Help Page)
add_action('admin_menu', function() {
    add_menu_page(
        'NMG Player Help',      // Page Title
        'NMG Player',           // Menu Title
        'manage_options',       // Capability
        'nmg-player-help',      // Slug
        'nmg_render_help_page', // Function to show the UI
        'dashicons-video-alt3', // Icon
        100                     // Position
    );
});

function nmg_render_help_page() {
    ?>
    <div class="wrap">
        <h1>NMG Broadcast Player Guide</h1>
        <p>Copy and paste these shortcodes into your posts or pages.</p>
        
        <table class="widefat fixed" cellspacing="0" style="margin-top:20px;">
            <thead>
                <tr>
                    <th class="manage-column" style="width: 20%;">Type</th>
                    <th class="manage-column">Shortcode to Copy</th>
                    <th class="manage-column">Description</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Standard Video</strong></td>
                    <td><code>[ntv_video id="VIDEO_ID" title="Your Title"]</code></td>
                    <td>Replace <code>VIDEO_ID</code> with the code from the NTV VOD URL.</td>
                </tr>
                <tr class="alternate">
                    <td><strong>Live TV</strong></td>
                    <td><code>[ntv_video type="live" title="NTV Uganda Live"]</code><br><code>[ntv_video type="live" id="LIVE_ID" title="NTV Uganda Live"]</code></td>
                    <td>Shows the live NTV stream. Use default or provide a specific <code>LIVE_ID</code> if you have one.</td>
                </tr>
                <tr>
                    <td><strong>Radio Player</strong></td>
                    <td><code>[ntv_video type="radio" id="STREAM_URL" title="Station Name" logo="LOGO_URL"]</code></td>
                    <td>Modern radio player with play/pause, volume, and station branding.</td>
                </tr>
                <tr class="alternate">
                    <td><strong>Radio (Custom Colors)</strong></td>
                    <td><code>[ntv_video type="radio" id="STREAM_URL" title="Station Name" bg="#1a1a2e" accent="#e50914"]</code></td>
                    <td>Customize background and accent colors.</td>
                </tr>
                <tr>
                    <td><strong>Live Audio (Basic)</strong></td>
                    <td><code>[ntv_video type="audio" id="STREAM_URL" title="Radio Title"]</code></td>
                    <td>Simple HTML5 audio player (legacy).</td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top: 30px; padding: 15px; background: #fff; border-left: 4px solid #0073aa; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h3>📻 Radio Player Examples</h3>
            <p><strong>KFM Radio:</strong></p>
            <code style="display:block; background:#f5f5f5; padding:10px; margin:10px 0; border-radius:4px;">[ntv_video type="radio" id="http://radio.kfm.co.ug:8000/stream" title="933 KFM" logo="https://www.kfm.co.ug/wp-content/uploads/2025/08/kfm-Yellow-logo-4.png"]</code>
            <p><strong>With custom colors:</strong></p>
            <code style="display:block; background:#f5f5f5; padding:10px; margin:10px 0; border-radius:4px;">[ntv_video type="radio" id="http://radio.kfm.co.ug:8000/stream" title="933 KFM" logo="https://www.kfm.co.ug/wp-content/uploads/2025/08/kfm-Yellow-logo-4.png" bg="#0C4FA6" accent="#FFD700"]</code>
        </div>

        <div style="margin-top: 20px; padding: 15px; background: #fff; border-left: 4px solid #e50914; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h3>💡 Pro Tip:</h3>
            <p>If you see the raw text on your site, make sure you are using the <strong>Shortcode Block</strong> in the WordPress editor, not a regular Paragraph block.</p>
        </div>

        <div style="margin-top: 20px; padding: 15px; background: #fff; border-left: 4px solid #46b450; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h3>🎨 Radio Player Parameters</h3>
            <table class="widefat" style="margin-top:10px;">
                <tr><td><code>id</code></td><td><strong>Required.</strong> The stream URL (e.g., http://radio.kfm.co.ug:8000/stream)</td></tr>
                <tr><td><code>title</code></td><td>Station name displayed in the player</td></tr>
                <tr><td><code>logo</code></td><td>URL to station logo image</td></tr>
                <tr><td><code>bg</code></td><td>Background color (default: #1a1a2e)</td></tr>
                <tr><td><code>accent</code></td><td>Accent/button color (default: #e50914)</td></tr>
            </table>
        </div>
    </div>
    <?php
}

// 2. Add the "Beautification" CSS (Updated for a sleeker look)
function ntv_player_styles() {
    echo '
    <style>
        .custom-video-wrapper {
            max-width: 900px;
            margin: 25px auto;
            background: #111;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0,0,0,0.6);
            font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            border: 1px solid #222;
        }
        .video-header {
            padding: 15px 20px;
            background: #000;
            border-bottom: 2px solid #e50914; /* NTV Red Line */
        }
        .video-title-text {
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
            text-transform: capitalize;
        }
        .video-body {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
            height: 0;
            background: #000;
        }
        .video-body iframe {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
        }
        .video-footer {
            padding: 10px 20px;
            background: #0a0a0a;
            color: #555;
            font-size: 12px;
            text-align: right;
        }
        .custom-audio-wrapper .audio-body {
            padding: 40px 20px;
            background: #000;
            min-height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .custom-audio-wrapper audio {
            width: 100%;
            max-width: 100%;
            outline: none;
        }
        .custom-audio-wrapper audio::-webkit-media-controls-panel {
            background-color: #1a1a1a;
        }
        .custom-audio-wrapper audio::-webkit-media-controls-play-button {
            background-color: #e50914;
            border-radius: 50%;
        }

        /* NMG Radio Player Styles */
        .nmg-radio-player {
            max-width: 500px;
            margin: 20px auto;
            background: var(--radio-bg, #1a1a2e);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.4);
            font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }
        .nmg-radio-player audio { display: none; }
        .nmg-radio-inner {
            display: flex;
            align-items: center;
            padding: 20px;
            gap: 16px;
        }
        .nmg-radio-logo {
            flex-shrink: 0;
            width: 70px;
            height: 70px;
            border-radius: 12px;
            overflow: hidden;
            background: rgba(255,255,255,0.1);
        }
        .nmg-radio-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .nmg-radio-info {
            flex: 1;
            min-width: 0;
        }
        .nmg-radio-title {
            display: block;
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .nmg-radio-status {
            display: block;
            color: rgba(255,255,255,0.6);
            font-size: 13px;
        }
        .nmg-radio-status.live {
            color: var(--radio-accent, #e50914);
        }
        .nmg-radio-controls {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .nmg-radio-play {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            border: none;
            background: var(--radio-accent, #e50914);
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.15s, box-shadow 0.15s;
            box-shadow: 0 4px 15px rgba(229, 9, 20, 0.4);
        }
        .nmg-radio-play:hover {
            transform: scale(1.08);
        }
        .nmg-radio-play:active {
            transform: scale(0.95);
        }
        .nmg-radio-play svg {
            width: 28px;
            height: 28px;
        }
        .nmg-radio-volume {
            display: flex;
            align-items: center;
            gap: 6px;
            color: rgba(255,255,255,0.7);
        }
        .nmg-volume-slider {
            width: 80px;
            height: 4px;
            -webkit-appearance: none;
            appearance: none;
            background: rgba(255,255,255,0.2);
            border-radius: 2px;
            outline: none;
        }
        .nmg-volume-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #fff;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        }
        .nmg-volume-slider::-moz-range-thumb {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #fff;
            cursor: pointer;
            border: none;
        }
        @media (max-width: 480px) {
            .nmg-radio-inner { padding: 16px; gap: 12px; }
            .nmg-radio-logo { width: 50px; height: 50px; }
            .nmg-radio-title { font-size: 15px; }
            .nmg-radio-play { width: 48px; height: 48px; }
            .nmg-radio-play svg { width: 24px; height: 24px; }
            .nmg-radio-volume { display: none; }
        }
    </style>';
}
add_action('wp_head', 'ntv_player_styles');

// 3. Add Radio Player JavaScript
function ntv_radio_player_scripts() {
    echo '
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".nmg-radio-player").forEach(function(player) {
            var audio = player.querySelector("audio");
            var playBtn = player.querySelector(".nmg-radio-play");
            var iconPlay = playBtn.querySelector(".icon-play");
            var iconPause = playBtn.querySelector(".icon-pause");
            var iconLoading = playBtn.querySelector(".icon-loading");
            var status = player.querySelector(".nmg-radio-status");
            var volumeSlider = player.querySelector(".nmg-volume-slider");
            
            audio.volume = 0.8;
            
            function showIcon(icon) {
                iconPlay.style.display = "none";
                iconPause.style.display = "none";
                iconLoading.style.display = "none";
                icon.style.display = "block";
            }
            
            playBtn.addEventListener("click", function() {
                if (audio.paused) {
                    // Stop other players
                    document.querySelectorAll(".nmg-radio-player audio").forEach(function(a) {
                        if (a !== audio && !a.paused) {
                            a.pause();
                            var otherPlayer = a.closest(".nmg-radio-player");
                            otherPlayer.querySelector(".icon-play").style.display = "block";
                            otherPlayer.querySelector(".icon-pause").style.display = "none";
                            otherPlayer.querySelector(".nmg-radio-status").textContent = "Click to play";
                            otherPlayer.querySelector(".nmg-radio-status").classList.remove("live");
                        }
                    });
                    showIcon(iconLoading);
                    status.textContent = "Connecting...";
                    audio.play();
                } else {
                    audio.pause();
                }
            });
            
            audio.addEventListener("playing", function() {
                showIcon(iconPause);
                status.textContent = "● Live";
                status.classList.add("live");
            });
            
            audio.addEventListener("pause", function() {
                showIcon(iconPlay);
                status.textContent = "Click to play";
                status.classList.remove("live");
            });
            
            audio.addEventListener("waiting", function() {
                showIcon(iconLoading);
                status.textContent = "Buffering...";
            });
            
            audio.addEventListener("error", function() {
                showIcon(iconPlay);
                status.textContent = "Stream unavailable";
                status.classList.remove("live");
            });
            
            if (volumeSlider) {
                volumeSlider.addEventListener("input", function() {
                    audio.volume = this.value / 100;
                });
            }
        });
    });
    </script>';
}
add_action('wp_footer', 'ntv_radio_player_scripts');
