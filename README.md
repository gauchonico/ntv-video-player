# NTV Video Player WordPress Plugin

WordPress plugin for embedding NTV videos with a custom player interface.

## Features

- **Standard Video Embedding**: Embed NTV videos using video IDs
- **Live TV Streams**: Embed live NTV broadcasts
- **Audio Streams**: Support for audio/radio streams
- **Custom Styling**: Beautiful, modern player interface with NTV branding
- **Admin Help Page**: Built-in guide for using shortcodes

## Installation

1. Upload the `ntv-video-player.php` file to your WordPress `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Access the help guide via **NMG Player** in the WordPress admin menu

## Usage

### Standard Video
```
[ntv_video id="VIDEO_ID" title="Your Video Title"]
```

### Live TV
```
[ntv_video type="live" title="NTV Uganda Live"]
```

### Audio Stream
```
[ntv_video type="audio" id="STREAM_URL" title="Radio Title"]
```

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher

## License

Proprietary - Nation Media Group
