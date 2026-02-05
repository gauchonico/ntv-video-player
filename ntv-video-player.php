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
        'id'    => '',
        'title' => 'Watch Video',
        'type'  => 'video' // 'video', 'live', or 'audio'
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

    // Handle Audio Stream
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
                    <td><strong>Live Audio</strong></td>
                    <td><code>[ntv_video type="audio" id="STREAM_URL" title="Radio Title"]</code></td>
                    <td>Paste your <code>.mp3</code> or <code>.m3u8</code> stream link in the ID.</td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top: 30px; padding: 15px; background: #fff; border-left: 4px solid #e50914; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h3>Pro Tip:</h3>
            <p>If you see the raw text on your site, make sure you are using the <strong>Shortcode Block</strong> in the WordPress editor, not a regular Paragraph block.</p>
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
    </style>';
}
add_action('wp_head', 'ntv_player_styles');