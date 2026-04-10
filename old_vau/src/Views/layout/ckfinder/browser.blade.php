<!DOCTYPE html>
<!--
Copyright (c) 2007-2024, CKSource Holding sp. z o.o. All rights reserved.
For licensing, see LICENSE.html or https://ckeditor.com/sales/license/ckfinder
-->
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=no">
    <title>NASANI - File Browser</title>
</head>

<body>

    <script src="{{ assets('assets/ckfinder/ckfinder.js') }}"></script>
    <script>
        CKFinder.config({
            connectorPath: "{{ request()->root() }}/ckfinder/connector"
        });
        CKFinder.start({
            plugins: [
                '{{ @assets('assets/ckfinder/plugins/StatusBarInfo/StatusBarInfo.js') }}'
            ],
            onInit: function(finder) {
                function showErrorDialog(errorMessage) {
                    finder.request('dialog:info', {
                        msg: errorMessage
                    });
                }
                finder.request('files:deleted', function(event) {});
                finder.on('command:error:FileUpload', function(event) {
                    const response = event.data.response;
                    showErrorDialog(response.error.message);
                });
            }
        });
    </script>
</body>

</html>
