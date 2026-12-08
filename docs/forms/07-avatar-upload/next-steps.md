# Next steps

A photo upload can grow in many directions, depending on where your photos go and how they're shown. Here are some ways to take yours further. None of them are built or tested here, so add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Move the file while checking it | Input filter | Add the `RenameUpload` filter, which runs after the validators. With Mezzio's uploads, give it the `stream_factory` and `upload_file_factory` options too |
| Keep a good photo while other fields have errors | Form and storage | Put it in temporary storage, and carry a reference you can check, so people needn't choose it again |
| Show the current photo | Template | Add it above the field, with alternative text such as "Your current photo" |
| Preview and crop | A small script | Keep the plain file field working for when the script doesn't run |
| Accept several files | Form | Add the `multiple` attribute. The value becomes a list, so `setSubmission()` and the code that stores it must expect one |
| Scan for malware | Handler | Scan the file before you store it |
| Upload large files | Storage service | Send them straight to object storage with a signed address, so they never pass through PHP |
