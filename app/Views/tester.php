<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Power BI Cordova App</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/powerbi-client/2.19.0/powerbi.min.js"></script>
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        #reportContainer {
            height: 100%;
            width: 100%;
        }
    </style>
</head>
<body>
    <div id="reportContainer"></div>
    <script type="text/javascript">
        // Power BI Embed Configuration
        var embedConfig = {
            type: 'report',
            id: '669c5f28-3295-4253-ab59-ce3ff18d5e46', //<YOUR_REPORT_ID>
            embedUrl: 'https://app.powerbi.com/reportEmbed?reportId=669c5f28-3295-4253-ab59-ce3ff18d5e46&autoAuth=true&ctid=278c50f3-c415-4fce-8944-3f9e0980af92', //<YOUR_EMBED_URL>
            accessToken: 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiIsIng1dCI6IktRMnRBY3JFN2xCYVZWR0JtYzVGb2JnZEpvNCIsImtpZCI6IktRMnRBY3JFN2xCYVZWR0JtYzVGb2JnZEpvNCJ9.eyJhdWQiOiJodHRwczovL2FuYWx5c2lzLndpbmRvd3MubmV0L3Bvd2VyYmkvYXBpIiwiaXNzIjoiaHR0cHM6Ly9zdHMud2luZG93cy5uZXQvMjc4YzUwZjMtYzQxNS00ZmNlLTg5NDQtM2Y5ZTA5ODBhZjkyLyIsImlhdCI6MTcyNDE0MjgzNSwibmJmIjoxNzI0MTQyODM1LCJleHAiOjE3MjQxNDY3MzUsImFpbyI6IkUyZGdZTmpFOWZLNGpRdDdsRnZNVlovOE9UbmxBQT09IiwiYXBwaWQiOiI2OWU3MjE0MS1iMDU0LTRmZGItOGM5Yy1lMWQyMGMwMzZmZTAiLCJhcHBpZGFjciI6IjEiLCJpZHAiOiJodHRwczovL3N0cy53aW5kb3dzLm5ldC8yNzhjNTBmMy1jNDE1LTRmY2UtODk0NC0zZjllMDk4MGFmOTIvIiwiaWR0eXAiOiJhcHAiLCJvaWQiOiJjYjdhZTdkNS1hNjI3LTQzODgtOGRkZi1kNDI5Y2RjMDdkMGIiLCJyaCI6IjAuQWIwQTgxQ01KeFhFemstSlJELWVDWUN2a2drQUFBQUFBQUFBd0FBQUFBQUFBQUFEQVFBLiIsInN1YiI6ImNiN2FlN2Q1LWE2MjctNDM4OC04ZGRmLWQ0MjljZGMwN2QwYiIsInRpZCI6IjI3OGM1MGYzLWM0MTUtNGZjZS04OTQ0LTNmOWUwOTgwYWY5MiIsInV0aSI6IlIxb1J2UUp6amtPVG5WUWN0U2hMQUEiLCJ2ZXIiOiIxLjAiLCJ4bXNfaWRyZWwiOiI3IDI4In0.csA31QDe6xBL3lE8711QWZKuUCgrwXuv52FNmFEX5EToC_deY6b2hRGDiIqXWQ1PrdQtE0Dr0Ky1DtQK61cDSCMPZfwS5NIThXcwZNZvp8THkWnQIYIgvxsHD_4q70MuAmK5pWHHStcQHSejsuZh6lKjrgQbGNoh2aI65glr3wWHekLp5TRUFS7GNJD-4hFWi0MpWzVjK5vvr3yWBnFYmvzXAILnZ5Bee_tqGe6t_WM3PN85l5tELrwQJEh-dl7JRcONa8_JuRlJr82YdYpw4oi_5483RFNbXVbNnQqfsv-w3WH_6cGVo6YpZYfYkn4z03dqn-76KWhaR8fHibLDVQ', // <YOUR_ACCESS_TOKEN>
            tokenType: 'embed' // Directly specify the token type as a string
        };

        // Get a reference to the embedded report container
        var reportContainer = document.getElementById('reportContainer');

        // Embed the Power BI report
        var report = powerbi.embed(reportContainer, embedConfig);

        // Handle events (optional)
        report.on('loaded', function() {
            console.log('Report loaded');
        });

        report.on('rendered', function() {
            console.log('Report rendered');
        });

        report.on('error', function(event) {
            console.error(event.detail);
        });
    </script>
</body>
</html>
