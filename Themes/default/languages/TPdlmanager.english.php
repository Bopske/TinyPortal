<?php

// Version: 3.1.0; TPdlmanager

global $scripturl;

//Admin
$txt['tp-dltabs4'] = 'Admin';

//Settings
$txt['tp-dltabs1'] = 'Settings';
$txt['tp-dlmanoff'] = 'TPdownloads is NOT active';
$txt['tp-dlmanon'] = 'TPdownloads is active';
$txt['tp-dlscreenshot'] = 'Screenshot';
$txt['tp-mb'] = ' Mb';
$txt['tp-gb'] = ' Gb';
$txt['tp-bytes'] = ' bytes';

$txt['tp-dlwysiwygdesc'] = 'Changing this setting will change the editor used in the downloads. Please note that when changing the editor the existing introduction text and download descriptions that have been written using a different editor, may need to be updated in future. Change this setting only when you are sure.';

//Admin

//Add/Edit Categories
$txt['tp-dltabs2'] = 'Add category';

//Upload
$txt['tp-dl-upload-details'] = 'Download details';
$txt['tp-dl-upload-ftp-file'] = 'Selected FTP file';
$txt['tp-dl-upload-choose-category'] = 'Choose a category';
$txt['tp-dl-upload-appearance'] = 'Appearance';
$txt['tp-dl-upload-attachment'] = 'Attach to a download';
$txt['tp-dl-upload-topic'] = 'Support topic';
$txt['tp-dl-upload-topic-message'] = 'Topic message';
$txt['tp-dl-upload-approval'] = 'Your submission will be reviewed before it is published.';
$txt['tp-dl-upload-submit'] = 'Submit download';
$txt['tp-dl-upload-correct-errors'] = 'Review the highlighted fields. If you selected any files, choose them again before submitting.';
$txt['tp-dl-upload-no-categories'] = 'There are no categories available for your upload.';
$txt['tp-dl-upload-title-required'] = 'Enter a download title.';
$txt['tp-dl-upload-category-required'] = 'Choose an available category.';
$txt['tp-dl-upload-invalid-attachment'] = 'Choose a download in the selected category or leave the attachment empty.';
$txt['tp-dl-upload-invalid-board'] = 'Choose a forum board where you can post a support topic.';
$txt['tp-dl-upload-file-too-large'] = 'Choose a file no larger than %s.';
$txt['tp-dlupload-no-title'] = '-no title-';
$txt['tp-dltabs3'] = 'Upload';
$txt['tp-downloadss1'] = 'Files';
$txt['tp-warnsubmission'] = 'All uploaded files will need activation by an administrator.';
$txt['tp-dlnotitle'] = '-no title-';
$txt['tp-dluploadfile'] = 'File to upload:';
$txt['tp-dlexternalfile'] = 'External URL:';
$txt['tp-dlnoupload'] = 'Do not upload anything, just create an empty item.';
$txt['tp-dluploadpic'] = 'Additional picture for screenshot:';
$txt['tp-dlmissingboards'] = 'You have not selected any boards yet.';
$txt['tp-dlmissingboards2'] = 'Select on or more boards in the settings screen?';
$txt['tp-dlcreatetopic_announce_desc'] = 'After the download topic is created, SMF opens a screen where you can choose which membergroups receive an email about it. The email is sent only after you confirm.';
$txt['tp-dlchooseboard'] = 'Choose board to post topic in';
$txt['tp-dlcreatetopic_announce'] = 'Announce it?';
$txt['tp-dlcreatetopic_sticky'] = 'Set as sticky?';

$txt['tp-adminonly'] = 'You are not allowed in this section.';

$txt['tp-dluploadnotallowed'] = 'Sorry, uploading files is currently not allowed.';
$txt['tp-dlnotuploaded'] = 'File was not uploaded. Error %s';
$txt['tp-dluploadfailure'] = 'The upload was not able to complete: you may have forgotten to specify a file for the upload. It might also happen because the file you specified took too long to upload or is bigger than the server will allow.';
$txt['tp-dlmaxerror'] = 'The maximum size for an uploaded file is ';
$txt['tp-dlexterror'] = 'You can only upload one of the following file formats';
$txt['tp-dlfileerror'] = 'The file no longer exists on the server';
$txt['tp-dlerrorfile'] = 'Your file was';
$txt['tp-dlnoninteger'] = 'Attempt to specify a non-integer value!';

//Edit file
$txt['tp-dluploadattach'] = 'Attach to an existing file?';
$txt['tp-dlnotapprovedyet'] = 'The file is not approved yet.';
$txt['tp-confirmdelete'] = 'Are you sure you want to delete?';
$txt['tp-dlfilenotdel'] = 'Unable to delete the actual file, but the item was deleted.';
$txt['tp-dl-delete-failed'] = 'The download could not be deleted. Reload the page and try again.';

//Submissions
$txt['tp-dlsubmissions'] = 'Submissions';
$txt['tp-nosubmissions'] = 'There are no submissions awaiting approval.';

//FTP
$txt['tp-dlftp'] = 'FTP';
$txt['tp-ftpfolderdesc'] = 'Using an FTP client you can upload multiple files to the tp-downloads folder on your server. This is the folder used. If you write something in the "New category" field, a new category will be automatically created with that name. Otherwise the file(s) will be assigned to the category selected in the dropdown list. Note that this also acts as a parent category when using new-category option.';

$txt['tp-dlmakeitem2'] = 'Assigning the file';

//Main
$txt['tp-recentuploads'] = 'Recent files';
$txt['tp-mostpopweek'] = 'Most downloaded this week';
$txt['tp-mostpop'] = 'Most downloaded files ever';

$txt['tp-dl1file'] = 'File';

$txt['tp-sortby'] = 'Sort by';
$txt['tp-id'] = 'ID';
$txt['tp-itemdownloads'] = 'Downloads';
$txt['tp-last_access'] = 'Last access';
$txt['tp-itemlastdownload'] = ' Last accessed';
$txt['tp-author_id'] = 'Author';
$txt['tp-created'] = 'Created';
$txt['tp-ratedownload'] = 'Give this download a rating of';
$txt['tp-dlhaverated'] = 'You have rated this item.';

//Stats & Search
$txt['tp-downloadsection'] = 'Download section';
$txt['tp-dlstatscats'] = 'Categories with the most files';
$txt['tp-dlstatsviews'] = 'Most viewed downloads';
$txt['tp-dlstatsdls'] = 'Most downloaded files';
$txt['tp-dlstatssize'] = 'Largest files';
$txt['tp-dlstats-empty'] = 'No statistics to display.';
$txt['tp-dlstats-gigabytes'] = 'GB';

$txt['tp-dlsearch'] = 'Search in TPdownloads';
$txt['tp-searcharea-name'] = 'Search titles';
$txt['tp-searcharea-descr'] = 'Search descriptions';
$txt['tp-dlsearchresults'] = 'Downloads search results';

//Strings called from source files
$txt['tp-dladmin'] = 'Administration';
$txt['tp-dlheader1'] = 'Downloads';
$txt['tp-mainpage'] = 'Main';
$txt['tp-dlheader2'] = 'You can create categories here, edit each one with permissions, names and icons and upload files into them. There is also a ftp screen where you can assign pre-uploaded files to a download item or category. Submitted files screen can also be found here, it allows you to either approve or reject (delete) them.';
$txt['tp-dlheader3'] = 'Manage categories and items in TPdownloads';
$txt['tp-dlssnotdel'] = 'Unable to delete the actual screenshot, but the item was deleted.';
$txt['tp-dl-screenshot-replace-failed'] = 'The screenshot could not be replaced. Reload the page and try again.';
$txt['tp-dl-screenshot-cleanup-failed'] = 'Could not remove the old download screenshot file: %s.';
$txt['tp-dlnonint'] = 'Sorry, you attempted to specify a non-integer value!';
$txt['tp-notallowed'] = 'You are not allowed to access this section.';

//General strings
$txt['tp-downloadss3'] = 'This is an empty item';
$txt['tp-nodownload'] = 'No download';
$txt['tp-downloadss2'] = 'Click here to download the file';

//Secure upload
$txt['tp-secuploadnotallowed'] = 'Download upload not permitted.';
$txt['tp-secuploadinvalid'] = 'Invalid uploaded file..';
$txt['tp-secuploadtoolarge'] = 'Download exceeds permitted size.';
$txt['tp-secuploadnodir'] = 'Download directory is unavailable.';
$txt['tp-secuploadnotsafe'] = 'Unsafe upload content.';
$txt['tp-secuploadinvalidimage'] = 'Invalid image content.';
$txt['tp-secuploadnotstored'] = 'Unable to store uploaded file.';

// TPdlmanager
$txt['tp-tpdlmanager-dlmanageroff'] = 'The TPdownloads module is not active.';
$txt['tp-tpdlmanager-incategory'] = ' in ';
$txt['tp-dlsubmitsuccess2'] = 'The upload was successful.';
$txt['tp-dlsubmitsuccess'] = 'Thanks for your submission. <br><br>The uploaded file will be reviewed by a moderator before appearing in the download section.';
