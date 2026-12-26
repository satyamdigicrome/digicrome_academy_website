/**
 * Saves leads from the Digicrome counselling page into this Google Sheet.
 * Setup steps are in README.md, next to this file.
 */

// Paste the value of LEAD_SHEET_SECRET from the website .env file between the quotes.
var SECRET = '';

var SHEET_NAME = 'Leads';

// Column title in the sheet -> field sent by the website.
// You may add your own columns (Status, Notes...) to the right of these.
var COLUMNS = [
  ['Date and time', 'submitted_at'],
  ['Name', 'name'],
  ['Mobile', 'phone'],
  ['Email', 'email'],
  ['Course', 'course'],
  ['Form', 'form'],
  ['Button clicked', 'cta'],
  ['Source', 'source'],
  ['UTM source', 'utm_source'],
  ['UTM medium', 'utm_medium'],
  ['UTM campaign', 'utm_campaign'],
  ['UTM content', 'utm_content'],
  ['Consent', 'consent'],
  ['Lead ID', 'lead_id']
];

function doPost(e) {
  var lock = LockService.getScriptLock();
  try {
    var body = JSON.parse(e.postData.contents);
    if (!SECRET || body.secret !== SECRET) return reply({ ok: false, error: 'Wrong secret' });
    if (!body.lead || !body.lead.lead_id) return reply({ ok: false, error: 'No lead in request' });

    lock.waitLock(10000); // two leads at the same moment must not share a row

    var sheet = getSheet();
    if (!isSaved(sheet, body.lead.lead_id)) {
      var row = COLUMNS.map(function (column) {
        return column[1] === 'submitted_at' ? body.lead.submitted_at : asText(body.lead[column[1]]);
      });
      sheet.getRange(sheet.getLastRow() + 1, 1, 1, row.length).setValues([row]);
      SpreadsheetApp.flush();
    }
    return reply({ ok: true });
  } catch (error) {
    return reply({ ok: false, error: String(error) });
  } finally {
    lock.releaseLock();
  }
}

function getSheet() {
  var book = SpreadsheetApp.getActiveSpreadsheet();
  var sheet = book.getSheetByName(SHEET_NAME) || book.insertSheet(SHEET_NAME);
  if (sheet.getLastRow() === 0) {
    var titles = COLUMNS.map(function (column) { return column[0]; });
    sheet.getRange(1, 1, 1, titles.length).setValues([titles]).setFontWeight('bold');
    sheet.setFrozenRows(1);
  }
  return sheet;
}

// If the visitor presses the button again after a slow reply, do not add the lead twice.
function isSaved(sheet, leadId) {
  var last = sheet.getLastRow();
  var count = Math.min(200, last - 1);
  if (count < 1) return false;
  return sheet.getRange(last - count + 1, COLUMNS.length, count, 1).getValues()
    .some(function (row) { return String(row[0]) === leadId; });
}

// The leading ' makes Sheets keep the value as plain text, so nobody can send a formula.
function asText(value) {
  return value ? "'" + String(value) : '';
}

function reply(result) {
  return ContentService.createTextOutput(JSON.stringify(result))
    .setMimeType(ContentService.MimeType.JSON);
}
