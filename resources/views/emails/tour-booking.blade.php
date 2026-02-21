<!DOCTYPE html>
<html>

<head>
    <title>New Tour Booking</title>
</head>

<body>
    <h2>New Tour Booking Received</h2>
    <p><strong>Tour:</strong> {{ $tripForm->tour->translations->first()->title ?? 'Tour #' . $tripForm->tour_id }}</p>
    <p><strong>Name:</strong> {{ $tripForm->name }}</p>
    <p><strong>Email:</strong> {{ $tripForm->email }}</p>
    <p><strong>Phone:</strong> {{ $tripForm->phone }}</p>
    <p><strong>Nationality:</strong> {{ $tripForm->nationality }}</p>
    <p><strong>Adults:</strong> {{ $tripForm->noOfAdults }}</p>
    <p><strong>Children:</strong> {{ $tripForm->noOfChildren }}</p>
    <p><strong>Infants:</strong> {{ $tripForm->noOfInfants }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ $tripForm->message }}</p>
</body>

</html>
