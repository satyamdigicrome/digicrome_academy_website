# Connect the counselling page to a Google Sheet

Page: `/book-free-counselling`. Every form on it saves one row in your Google Sheet.

You do this once. You need the Google account that should own the sheet.

## 1. Make the sheet

1. Open https://sheets.new and give the sheet a name, for example `Digicrome Counselling Leads`.
2. In the menu, click **Extensions > Apps Script**. A code editor opens.

## 2. Add the script

1. Delete everything in the editor.
2. Open `Code.gs` from this folder, copy all of it and paste it in the editor.
3. Open the website `.env` file and find `LEAD_SHEET_SECRET`. Copy the value after `=`.
4. In the editor, paste it between the quotes in this line: `var SECRET = '';`
5. Click the **Save** icon.

## 3. Publish the script

1. Click **Deploy > New deployment**.
2. Click the gear icon and choose **Web app**.
3. Set **Execute as** to **Me**.
4. Set **Who has access** to **Anyone**. This lets the website reach the script. Without the secret, nobody can add rows, and your sheet itself stays private.
5. Click **Deploy**, then **Authorize access**, and allow it with your Google account. If Google says it has not verified the app, click **Advanced** and then **Go to ... (unsafe)**. It is your own script.
6. Copy the **Web app URL**. It ends with `/exec`.

## 4. Add the URL to the website

1. In `.env`, paste the URL after `LEAD_SHEET_URL=`.
2. Run `php artisan config:clear`.
3. Open `/book-free-counselling`, send one test lead, and check the sheet. The script creates a `Leads` tab with the column titles by itself.

On the live server, add both `LEAD_SHEET_URL` and `LEAD_SHEET_SECRET` to the live `.env` too, then run `php artisan config:clear` there.

## Good to know

- You can add your own columns, such as Status or Notes, to the right of the last column. Do not move or delete the existing columns.
- If you change the script later, click **Deploy > Manage deployments > Edit > New version**. The URL stays the same.
- If a lead cannot be saved, the visitor sees a message asking them to try again or call. The reason is written in `storage/logs/laravel.log`.
- Keep the URL and secret only in `.env`. Do not put them in page code or in git.
