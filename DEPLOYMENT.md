# WordPress Site Assistant Plugin Deployment Details

* **Hosting Platform**: WordPress.org SVN Repository
* **SVN Repository URL**: `https://plugins.svn.wordpress.org/axelsson-ai-site-assistant`
* **SVN Username**: `mathiasax`
* **Update Method**: Manual checkout, trunk/tags update, and commit (see detailed SVN instructions in `GEMINI.md` in the root).
* **Active Version Matching (Crucial)**: Keep the version identical on all 4 places:
  1. `axelsson-ai-site-assistant.php` Header (`Version: X.Y.Z`)
  2. Cache Busters in Asset Enqueues (`'X.Y.Z'`)
  3. `readme.txt` (`Stable tag: X.Y.Z`)
  4. `readme.txt` Changelog rubrik (`= X.Y.Z =`)
* **Local Compilation**:
  Execute the zip packaging shell commands from the root directory of the workspace to compile the installable ZIP file inside the `releases/` directory.
