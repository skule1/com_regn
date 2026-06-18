# Regnskapskomponent

63,5,2025VVVVVV

Registrering, Konto, rapportmal, rapport med klientfunksjon lagt inn

### Registreringsrutinen:

- Neste skritt
- Import fra Storebrand
- Import fra andre banker og betlaingsinstitusjoner

Oppdatering

### Registeringsrutinen:

- Oppdatering av refnr og bilagsnummer ved oppstart av transregister. Tar hensyn til tidligere år ved oppdatering av bilagsnummer. Nummerering fra historikken.

### Klientadministrasjon

To valg etter menyvalg: ny eller registrertebrukere.
Ny bruker: Bekrefter brukernavn, passord, virksomhetsnavn, epost, telefon
Deretter valg av regnskapsmodell, enten ved å velge filvalg eller velging av checkbokser.
Klient opprettes i klientregistrert ved tildeling av databasemappenavn og opplasting av klientdatabase.
Alle rutiner er deretter relatert til valg klientkode.
Ved nytt valg av klientmenyvalg, kan klienten logge ut, skifte klient.
Ny mal kan legges inn dersom historikken enten er tatt bakup av eller slettet.
testdata skal legges inn i de ulike malene.

Postnr oppslag lagt inn til poststed.

Klienthånteringen er nå lagt inn i regnskapsprogrammet.
Klientr oppretter en database reg1xxxxxx. I brukertabellen xxuser er databasenavnet lagt inn i feltet authProvider med tilleggsbokstaven X  (Xreg1xxxxxx). Så lenge X er med, kan balanserecord legges inn og endres. Recorden lagrese i trans-reisteret med Buntnr 0. Når bunten oppdateres, vil X bli fjernet  (Ennå ikke lagt inn) og oppdares i historikken.

Oppdatering av balanse

26.01.2026:
oppdatering hist/klient/saldo
