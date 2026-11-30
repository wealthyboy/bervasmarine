BERVAS AI EDITOR — PHASE 1

Includes file-based login, floating chat UI, authenticated message saving and
private file uploads. DOES NOT YET CONNECT TO AN AI MODEL OR EDIT WEBSITE CODE.

Patch root: /home/forge/bervasmarine.com

After your watcher merges this ZIP, run ONCE on the server:
  cd /home/forge/bervasmarine.com
  sudo -u forge php assets/ai-editor/setup-cli.php

Choose a username and a password (14+ characters). The CLI setup password
prompt is visible in your terminal, so run it privately and clear terminal
scrollback if needed. Do not send the password to ChatGPT.

Open https://bervasmarine.com/assets/ai-editor/login.php
Sign in. You will return to the homepage with a floating AI Editor button.

User records, sessions, uploads and chat logs live OUTSIDE the web root:
  /home/forge/.bervas-ai-editor/

Ensure HTTPS is enabled and /assets/ai-editor/ isn't cached by any proxy.
To remove the editor, remove the footer integration and /assets/ai-editor/ folder.

SECURITY: This is a phase-one pilot, not yet a production-grade AI code editor.
Do not give the PHP worker permissions to execute uploaded content.
