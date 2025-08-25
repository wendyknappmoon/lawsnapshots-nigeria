<!DOCTYPE html>
<html>
<head>
    <title>No News Found</title>
</head>
<body>
    <p>Dear user,</p>

    <p>We could not find any recent news related to your selected categories:</p>

    <ul>
        @foreach($categoryNames as $category)
            <li>{{ $category }}</li>
        @endforeach
    </ul>

    <p>Please check back later or update your category preferences.</p>

    <p>Thank you,<br>The News Team</p>
</body>
</html>
