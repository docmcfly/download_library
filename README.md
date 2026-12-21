# Typo3 Extension :: Download library

This extension provides a simple document library on your website. Selected frontend users upload documents (for example minutes, duty rosters or forms) themselves, without needing access to the TYPO3 backend. All visitors of the page see the documents and can download them. Documents that are no longer current can be moved to an archive, which is sorted by year and month.

It is made for a manageable group of people, for example a club or a volunteer fire brigade.

## Change log

> Not every version listed here has been released. Especially during larger restructurings, intermediate steps are listed as versions of their own, so that it stays clear how the finally released state was reached.

* 4.4.1 :: FIX: Submitting the upload form after the session expired or the permission was lost threw a property mapping exception (500). Now no file is stored, the normal view is shown and a message says that the upload was not performed.
* 4.4.0 :: ADD: The links to the documents can open in a new tab (plugin setting "Open documents in"). Default is the same window, as before. If you use your own copy of `Show.html`, add `additionalAttributes="{linkAttributes}"` to the two `f:link.file`.
* 4.3.0 :: UPD: The status date in the upload form is prefilled with today.
* 4.2.3 :: MTN: Moved the reference date in the upload form up, directly below the title.
* 4.2.2 :: MTN: Removed a duplicate assignment of the owner on upload. No change in behavior.
* 4.2.1 :: CLN: Removed a date filter for the document list that never had an effect. No change in behavior.
* 4.2.0 :: ADD: Documents can have a reference date, the date a document refers to (for example the day of the meeting for minutes). Per plugin it is disabled (default), optional or required, and the documents are sorted by it. The status date of a document is editable in the backend. **After the update, update the database schema.** If you use your own copy of `Show.html`, compare it with the new one: the reference date is new, and the two `reverse="true"` in the archive must be removed, otherwise months and documents appear in reverse order.
* 4.1.4 :: MTN: The date field uses the date picker of the browser, in the language of the visitor. Removed jQuery and bootstrap-datepicker. If you use your own copy of `Show.html`, compare it with the new one: the date field must have `type="date"`, and the three removed scripts must not be included anymore.
* 4.1.3 :: MTN: Unified the license headers of all files and renamed `LICENSE` to `LICENSE.txt`, the name the headers refer to.
* 4.1.2 :: FIX: Added the missing English texts (among others the confirmation questions for deleting and archiving), improved several texts in English and German, updated the translation files to XLIFF 1.2.
* 4.1.1 :: MTN: Removed `ext_emconf.php`. All extension metadata is now defined in `composer.json`.
* 4.1.0 :: UPD: **Breaking change:** The static TypoScript template was replaced by the site set `cylancer/cy-download-library`. Remove the static template "DownloadLibrary" from your TypoScript record. If you want to use your own templates, add the site set to your site and set the paths in the site settings. The old TypoScript constants had no effect before.
* 4.0.8 :: MTN: Cleaned up templates and JavaScript: no inline scripts anymore, repaired the label of the upload field, "file not found" is translatable, removed code of another extension from the datepicker script. If you use your own copies of the templates, compare them with the new ones.
* 4.0.7 :: CLN: **Breaking change:** Removed the upgrade wizard for the old extension `downloadlibrary`. If you still use `downloadlibrary`, update to version 3.1.0 and run the wizard there first.
* 4.0.6 :: FIX: Dates that don't exist (for example 31.02.2026) are rejected instead of being stored as another day.
* 4.0.5 :: DOC: Added a chapter on using the extension in an intranet, with `secure_downloads` as suggested extension.
* 4.0.4 :: FIX: A file is no longer stored if the title or the date of the upload is missing or invalid. Modernized the PHP code (strict types, return types, `null` instead of `false`).
* 4.0.3 :: FIX: Adapted TCA and FlexForm to TYPO3 14.3. The title of a document is shown and editable in the backend. The date field is configured as a native date. A document without owner no longer gets the first frontend user as owner when it is saved in the backend.
* 4.0.2 :: DOC: Added a manual to the README: requirements, installation, configuration, plugin settings and usage.
* 4.0.1 :: FIX: Uploads are checked server-side for login and user group. Only final documents can be archived. No more crashes for anonymous visitors or for documents without owner or file. Added missing error messages.
* 4.0.0 :: UPD: **Breaking change:** TYPO3 14.3 is required, TYPO3 13.4 is no longer supported. Adapted the plugin registration to TYPO3 14.3, corrected the extension key in `composer.json`, removed the empty `ext_tables.php`.

<details>
<summary>Older versions (before 4.0.0)</summary>

* 3.1.0   UPD  :: Release the bootsrap version 16
* 3.0.1   UPD  :: Update the TCA configuration
* 3.0.0   UPD  :: to TYPO3 13.4.x
* 2.0.0   UPD  :: to TYPO3 12.4.x
* 1.0.1   FIX  :: Remove button is visible for document owner.
* 1.0.0   FIX  :: Fix the plugin configuration/registry.
* 0.1.1   BUG  :: Remove debug outout.
* 0.1.0   BUG  :: The document remove button is display only for the document owner.
* 0.0.13  BUG  :: fixing the caching
* 0.0.12  BUG  :: fix the redirect after upload.
* 0.0.9   INIT :: First beta',

</details>

## Requirements

* TYPO3 14.3
* PHP 8.2 or higher
* [Bootstrap Package](https://extensions.typo3.org/extension/bootstrap_package) 16 (the templates use Bootstrap 5 classes and tabs)

## Limitations

* Only logged-in frontend users who belong to the configured user group can upload documents.
* Only the user who uploaded a document can delete or archive it in the frontend.
* The following file types can be uploaded: PDF, JPG, PNG, plain text (TXT) and OpenDocument (ODT, ODS, ODP). Microsoft Office files such as DOCX or XLSX are not accepted.
* A document can't be edited in the frontend. To replace it, delete it and upload it again.

## Installation

1. Install the extension via the Extension Manager or via Composer.
2. Update the database schema (Admin Tools > Maintenance > Analyze Database Structure). The extension needs the table `tx_cydownloadlibrary_domain_model_document`.
3. Flush all caches.

### Activate the site set

Add the set "Download library" (`cylancer/cy-download-library`) to your site (Sites > Setup > your site > Sets for this Site). Or add it to the `config.yaml` of the site:

```yaml
dependencies:
  - cylancer/cy-download-library
```

The set provides the settings for [your own templates](#own-templates). If you used the static template of an older version, remove it from your TypoScript record.

## Configuration

Prepare these three things in the backend before you add the plugin:

1. **A frontend user group** for the people who are allowed to upload, for example "Document editors". Assign the group to the respective frontend users. Members of a group that contains this group as a subgroup are allowed to upload as well.
2. **A folder for the files** in the file list, for example `fileadmin/downloads/`. All uploaded files are stored there. If a file with the same name already exists, the new file is renamed automatically.
3. **A folder for the records** in the page tree (a page of the type "Folder"). TYPO3 stores one record per document there, with title, date, owner and status.

### Using it in an intranet

By default the uploaded files are **public**. A login on the page hides the list, but not the files: TYPO3 links them directly, and your web server delivers them to anyone who knows or guesses the URL.

If the documents are meant for logged-in users only, you need two things. Neither of them works without the other:

1. **An extension that delivers the files after checking the access rights**, for example [Secure Downloads](https://extensions.typo3.org/extension/secure_downloads/) (`secure_downloads`, version 14.1 or higher for TYPO3 14.3). It replaces the file links on the website with protected links.
2. **A rule in your web server that blocks the direct access** to the document folder. On Apache this is an `.htaccess` file in that folder:

   ```apache
   Require all denied
   ```

   This blocks every file in the folder and its subfolders, so use a folder that contains nothing but protected documents. If you block by file extension instead, make sure that the list contains every type that can be uploaded (`pdf`, `jpg`, `jpeg`, `png`, `txt`, `odt`, `ods`, `odp`) and that it ignores upper and lower case. On nginx the rule belongs in the server configuration; ask your hoster if you can't change it yourself.

Also restrict the page with the plugin to the user groups that may read the documents.

> **Alternative:** [fal_securedownload](https://extensions.typo3.org/extension/fal_securedownload/) is more powerful, for example access rights can be set per folder and per file. It has not been verified with this extension yet. If you want to use it, run the tests below first and don't upload anything confidential before they pass.

**Test it before you upload anything confidential.** Open a private browser window, where you are not logged in, and check:

* The direct URL of a file (for example `https://www.example.org/fileadmin/downloads/test.pdf`) is refused. Try every file type you use.
* A protected link, copied while you were logged in, is refused as well, if that is what you expect.
* Logged in as a member of the group, the download works.

## Add the plugin to your website

Add the content element "Download library board" to the page on which the documents should appear, and fill in the settings:

| Setting | Meaning |
|---|---|
| Provided by | The frontend user group that is allowed to upload documents. Without a matching group nobody sees the upload form. |
| Document folder | The folder in the file list in which the uploaded files are stored. Without a folder no upload is possible. |
| Record Storage Page | The folder in the page tree in which the document records are stored and from which the list is read. |
| Open documents in | Where the links to the documents open: the same window (default) or a new tab. A new tab keeps the page with a half-filled upload form untouched, otherwise "Back" in the browser may show the form empty or half-filled. |
| Reference date | Whether the documents have a date they refer to: no reference date (default), optional or required. See [Reference date](#reference-date). |

### Own templates

To change the output, copy the files you want to change from `Resources/Private/` of the extension into your site package and enter the folders in the site settings, category "Download library":

| Setting | Key | Example |
|---|---|---|
| Path to your own templates | `cyDownloadLibrary.view.templateRootPath` | `EXT:my_sitepackage/Resources/Private/CyDownloadLibrary/Templates/` |
| Path to your own partials | `cyDownloadLibrary.view.partialRootPath` | `EXT:my_sitepackage/Resources/Private/CyDownloadLibrary/Partials/` |
| Path to your own layouts | `cyDownloadLibrary.view.layoutRootPath` | `EXT:my_sitepackage/Resources/Private/CyDownloadLibrary/Layouts/` |

Files that don't exist in your folders are taken from the extension, so you only need to copy the files you change.

## Using

What a visitor sees depends on who they are:

| | Not logged in, or not in the group | Member of the group | Owner of the document |
|---|:---:|:---:|:---:|
| See and download documents | yes | yes | yes |
| See the archive | yes | yes | yes |
| Upload a new document | no | yes | only as member of the group |
| Delete the document | no | no | yes |
| Archive the document (final versions only) | no | no | yes |

### Upload a document

1. Scroll to "Add a new document".
2. Enter a title.
3. If the plugin uses a reference date, enter it: the date the document refers to. Depending on the plugin settings it is optional or required.
4. Check "final version" if the document is finished. Leave it unchecked for a draft.
5. Choose the file.
6. Check the status date (as of when this version of the document is). It is prefilled with today; change it if needed.
7. Click "Save".

The document appears under "Open documents", marked as "Draft" or "Final version".

### Archive a document

Click the archive button (🗃) next to one of your own final documents and confirm the question. The document moves to the "Archive" section, where it is listed by the year and month of its date. Drafts can't be archived.

To bring a document back, an editor has to switch off "Is archived" in the record in the backend.

### Delete a document

Click the delete button (🗑) next to one of your own open documents and confirm the question. **The record and the file are deleted.** If you only want to take the document out of the current list, archive it instead.

### Reference date

A document has a **status date**: as of when this version of the document is. It can have a **reference date** in addition: the date the document is about. The minutes of the meeting on November 3, finished on November 20, have the reference date November 3 and the status date November 20.

The reference date is enabled per plugin, in the setting "Reference date":

| | No reference date | Optional | Required |
|---|:---:|:---:|:---:|
| Field in the upload form | no | yes | yes |
| Upload without reference date | yes | yes | no |
| Shown in the lists | no | if the document has one | if the document has one |
| Sorted by | status date | reference date, otherwise status date | reference date, otherwise status date |

Documents with the same reference date are sorted by their status date. Open documents and the months of a year are listed oldest first, the years of the archive newest first. The year and month under which an archived document appears follow the same date.

Changing the setting doesn't delete anything. Existing documents without a reference date stay valid, also if it is required.

#### Take over the reference date from existing titles

If your editors used to write the date into the title ("Minutes 03.11.2026"), the following statements move it into the reference date and remove it from the title. They work with MySQL 8 and MariaDB.

Only titles with exactly one valid date in the format `DD.MM.YYYY` are changed, and only if something is left of the title. A German "vom" or "am" in front of the date is removed with it. Files are not renamed, the status date is not changed.

1. Set the plugin to "Optional" or "Required" first, otherwise the date disappears from the title and is not shown anywhere.
2. **Back up the table `tx_cydownloadlibrary_domain_model_document`.** The old titles can't be restored otherwise.
3. Replace `123` with the uid of your folder for the records, in both statements.
4. Run the preview. It changes nothing and lists what the update would do. To leave out single documents, add `AND uid NOT IN (4, 8)` to both statements.

   ```sql
   SELECT uid,
          title AS old_title,
          TRIM(REGEXP_REPLACE(title, '(^|[ ,_-]+)((vom|am) +)?\\(?[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}\\)?', '')) AS new_title,
          STR_TO_DATE(REGEXP_SUBSTR(title, '[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}'), '%d.%m.%Y') AS new_reference_date
   FROM tx_cydownloadlibrary_domain_model_document
   WHERE pid = 123
     AND deleted = 0
     AND reference_date IS NULL
     AND title REGEXP '[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}'
     AND title NOT REGEXP '[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}.*[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}'
     AND CASE WHEN title REGEXP '(^|[^0-9])(0?[1-9]|[12][0-9]|3[01])\\.(0?[1-9]|1[0-2])\\.[12][0-9]{3}([^0-9]|$)'
         THEN SUBSTRING_INDEX(REGEXP_SUBSTR(title, '[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}'), '.', 1) + 0 <= DAY(LAST_DAY(CONCAT(
           SUBSTRING_INDEX(REGEXP_SUBSTR(title, '[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}'), '.', -1), '-',
           SUBSTRING_INDEX(SUBSTRING_INDEX(REGEXP_SUBSTR(title, '[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}'), '.', 2), '.', -1), '-01')))
         ELSE FALSE END
     AND TRIM(REGEXP_REPLACE(title, '(^|[ ,_-]+)((vom|am) +)?\\(?[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}\\)?', '')) <> '';
   ```

5. If the list looks right, run the update:

   ```sql
   UPDATE tx_cydownloadlibrary_domain_model_document
   SET reference_date = STR_TO_DATE(REGEXP_SUBSTR(title, '[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}'), '%d.%m.%Y'),
       title = TRIM(REGEXP_REPLACE(title, '(^|[ ,_-]+)((vom|am) +)?\\(?[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}\\)?', ''))
   WHERE pid = 123
     AND deleted = 0
     AND reference_date IS NULL
     AND title REGEXP '[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}'
     AND title NOT REGEXP '[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}.*[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}'
     AND CASE WHEN title REGEXP '(^|[^0-9])(0?[1-9]|[12][0-9]|3[01])\\.(0?[1-9]|1[0-2])\\.[12][0-9]{3}([^0-9]|$)'
         THEN SUBSTRING_INDEX(REGEXP_SUBSTR(title, '[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}'), '.', 1) + 0 <= DAY(LAST_DAY(CONCAT(
           SUBSTRING_INDEX(REGEXP_SUBSTR(title, '[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}'), '.', -1), '-',
           SUBSTRING_INDEX(SUBSTRING_INDEX(REGEXP_SUBSTR(title, '[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}'), '.', 2), '.', -1), '-01')))
         ELSE FALSE END
     AND TRIM(REGEXP_REPLACE(title, '(^|[ ,_-]+)((vom|am) +)?\\(?[0-9]{1,2}\\.[0-9]{1,2}\\.[0-9]{4}\\)?', '')) <> '';
   ```

## Known issues

* The files are linked directly from the file folder. Restricting access to the page does not protect the files: anyone who knows the link to a file can download it. Don't upload confidential documents unless you have set up the protection described in [Using it in an intranet](#using-it-in-an-intranet).

## Migration from downloadlibrary

This version can't migrate the data of the old extension `downloadlibrary`. Update to version 3.1.0 of this extension first, run the upgrade wizard "Migration the download library to the new database table", and then update to 4.x.
