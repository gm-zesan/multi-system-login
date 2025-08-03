<!DOCTYPE html>
<html>
<head>
    <title>Logging in</title>
</head>
<body>
    <h3>Welcome! Please click the button below to continue.</h3>
    <form id="autoRedirect" method="GET" action="{{ route('dashboard') }}">
        <button type="button" id="triggerBtn" onclick="openTabs()">Continue to Dashboard</button>
    </form>

    <script>
        function openTabs() {
            const softaUrl = "https://soft-app.deshicreative.com/auto-login?token={{ $token }}";
            window.open(softaUrl, '_blank');
            document.getElementById('autoRedirect').submit();
        }
    </script>
</body>
</html>
