<!DOCTYPE html>
<html>

<head>
    <title>New Tailor Tour Inquiry</title>
</head>

<body>
    <h2>New Tailor Tour Inquiry Received</h2>
    <p><strong>Name:</strong> {{ $tripForm->name }}</p>
    <p><strong>Email:</strong> {{ $tripForm->email }}</p>
    <p><strong>Phone:</strong> {{ $tripForm->phone }}</p>
    <p><strong>Nationality:</strong> {{ $tripForm->nationality }}</p>
    <p><strong>Arrival Date:</strong> {{ $tripForm->arrival_date }}</p>
    <p><strong>Departure Date:</strong> {{ $tripForm->departure_date }}</p>
    <p><strong>Adults:</strong> {{ $tripForm->noOfAdults }}</p>
    <p><strong>Children:</strong> {{ $tripForm->noOfChildren }}</p>
    <p><strong>Infants:</strong> {{ $tripForm->noOfInfants }}</p>
    <p><strong>Destinations:</strong> {{ $tripForm->destination }}</p>
    <p><strong>Flight Offer:</strong> {{ $tripForm->flight_offer ? 'Yes' : 'No' }}</p>
    <p><strong>Message/Budget:</strong></p>
    <p>{{ $tripForm->message }}</p>
</body>

</html>
