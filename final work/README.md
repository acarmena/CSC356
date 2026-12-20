<!-- this readme file was generated based on what I gave as a prompt as well as reviewed with the rubric -->

# Mars HQ | CSC356 Assignment 6.1 Final

A dispatcher packs a rover for a fictional Mars outpost. The flight log shows the latest 30 saved deliveries.

## Local setup

1. Copy MarsHQ into your XAMPP htdocs directory. Start Apache and MySQL.
2. In phpMyAdmin, import schema.sql. This creates mars356_draft and its manifests table. The script leaves existing rows intact.
3. Open http://localhost/MarsHQ/ in your browser. For a custom database setup, set MARS_PORT, MARS_USER and MARS_PASSWORD in the server environment. Defaults assume local XAMPP on port 3306 with root and a blank password. Keep this demo local.
4. Choose Load planner, pick an outpost and add supplies. Saving opens Flight log.

## Walkthrough and test evidence (aim for four minutes)

- 0:00–0:35 Show the overview and follow the navigation. Explain why a rover has a load limit.
- 0:35–1:25 Demonstrate accuracy. Select Gale Station. Four 30 kg solar panels should fill the 120 kg bar. Add one radio and show the 6 kg warning and disabled save. Remove the radio.
- 1:25–2:10 Demonstrate reliability. Save the load, show the destination and cargo in Flight log, then refresh. Check that the run ID appears only once. Compare with the manifests row in phpMyAdmin.
- 2:10–3:00 Demonstrate UI testing. Narrow the browser, tab through the inputs, and try Clear load. Check that all six quantities return to zero, Save is disabled and the navigation remains usable. Capture these checks in the recording.
- 3:00–4:00 Show cargo.json, the jQuery input handler, PHP validation and the database query. Explain why PHP recalculates the mass even though JavaScript previews it.

The planner is new.

Bundled jQuery 3.7.1 is distributed under the MIT license by OpenJS Foundation and other contributors. See https://jquery.org/license/
