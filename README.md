# Edutech Aman portfolio

Portfolio site for edutechaman.com. Plain HTML, CSS and JavaScript, with no build step.

- `index.html`: the whole page. Projects, reels and commercials are the `P`, `RL` and `TVC` lists in its script.
- `assets/`: photo, software logos, favicon and share image.
- `vendor/three.min.js`: three.js r128, used for the 3D hero and the fluid background.

## Run locally

    python -m http.server 5178

Then open http://localhost:5178.

## Email

The enquiry and booking forms send through FormSubmit to the address in `INBOX`. FormSubmit asks that inbox to activate the form the first time it is used on a domain.
Bookings are not checked against a calendar, so two people can pick the same time.

## Deploy

Serve the repository root as static files. On Hostinger, connect this repository under Git with branch `main` and an empty directory.
