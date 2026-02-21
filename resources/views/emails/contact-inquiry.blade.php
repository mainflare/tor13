<!DOCTYPE html>
<html>

<head>
    <title>New Contact Inquiry</title>
</head>

<body>
    <h2>New Contact Inquiry Received</h2>
    <p><strong>Name:</strong> {{ $contactForm->name }}</p>
    <p><strong>Email:</strong> {{ $contactForm->email }}</p>
    <p><strong>Phone:</strong> {{ $contactForm->phone }}</p>
    <p><strong>Nationality:</strong> {{ $contactForm->nationality }}</p>
    <p><strong>Arrival Date:</strong> {{ $contactForm->arrival_date }}</p>
    <p><strong>Departure Date:</strong> {{ $contactForm->departure_date }}</p>
    <p><strong>Adults:</strong> {{ $contactForm->noOfAdults }}</p>
    <p><strong>Children:</strong> {{ $contactForm->noOfChildren }}</p>
    <p><strong>Infants:</strong> {{ $contactForm->noOfInfants }}</p>
    <p><strong>Destination:</strong> {{ $contactForm->destination }}</p>
    <p><strong>Flight Offer:</strong> {{ $contactForm->flight_offer ? 'Yes' : 'No' }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ $contactForm->message }}</p>
</body>

</html>
