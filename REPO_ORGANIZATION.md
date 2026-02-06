# Repository Organization Guide

## Recommended Structure: Two Separate Repositories

### Repository 1: `ntv-video-player` (WordPress Plugin)
**Contains:**
- `ntv-video-player.php` (main plugin file)
- `.gitignore` (use the WordPress one)
- `README.md` (WordPress plugin documentation)

**GitHub Setup:**
```bash
# In your current folder, create a new branch or clean it up
cd /Users/lukyamuzinicholas/Desktop/development/ntv-video-player

# Remove Python files (we'll move them)
# Keep only: ntv-video-player.php, .gitignore, README.md

# Initialize git (if not already)
git init
git add ntv-video-player.php .gitignore README.md
git commit -m "Initial commit: NTV Video Player WordPress Plugin"

# Create repo on GitHub, then:
git remote add origin https://github.com/yourusername/ntv-video-player.git
git push -u origin main
```

---

### Repository 2: `pdf-news-feed` (Python Service)
**Contains:**
- `pdf_to_feed.py`
- `news_feed_api.py`
- `requirements.txt`
- `.gitignore` (rename `.gitignore.python` to `.gitignore`)
- `README.md` (rename `README.pdf-feed.md` to `README.md`)

**GitHub Setup:**
```bash
# Create a new folder for the Python project
cd /Users/lukyamuzinicholas/Desktop/development
mkdir pdf-news-feed
cd pdf-news-feed

# Copy Python files
cp ../ntv-video-player/pdf_to_feed.py .
cp ../ntv-video-player/news_feed_api.py .
cp ../ntv-video-player/requirements.txt .
cp ../ntv-video-player/.gitignore.python .gitignore
cp ../ntv-video-player/README.pdf-feed.md README.md

# Initialize git
git init
git add .
git commit -m "Initial commit: PDF to News Feed Converter"

# Create repo on GitHub, then:
git remote add origin https://github.com/yourusername/pdf-news-feed.git
git push -u origin main
```

---

## Alternative: Single Repository (Not Recommended)

If you really want everything in one repo, you could organize it like this:

```
ntv-media-tools/
├── wordpress-plugin/
│   ├── ntv-video-player.php
│   └── README.md
├── pdf-feed-service/
│   ├── pdf_to_feed.py
│   ├── news_feed_api.py
│   ├── requirements.txt
│   └── README.md
└── README.md
```

But **separate repos are cleaner** for:
- Independent versioning
- Different deployment pipelines
- Clearer documentation
- Easier collaboration

---

## Quick Commands Summary

**For WordPress Plugin Repo:**
```bash
# Use: .gitignore (WordPress version)
# Files: ntv-video-player.php, README.md
```

**For Python Service Repo:**
```bash
# Use: .gitignore.python → rename to .gitignore
# Files: pdf_to_feed.py, news_feed_api.py, requirements.txt, README.pdf-feed.md → rename to README.md
```
