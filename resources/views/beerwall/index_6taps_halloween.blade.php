<!DOCTYPE html>
<html lang="pl">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<!-- Meta tagi przeciw cache -->
	<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="Expires" content="0" />
	<title>Beer Wall 6 piw Halloween — Twin Brothers</title>
	@include('beerwall.partials.styles')
	<style>
		/* Ustawienia tylko dla widoku 6 piw */
		.row { padding: 1.6vh 0.5vw 1.6vh 1vw; }
		.row.is-empty { min-height: 0; padding: 1vh 0.5vw 1vh 1vw; }
		.mug { width: 6vh; height: 6vh; }
		.beer-badge { width: 3.5vh; height: 4vh; font-size: 4vh; }
		.name { font-size: 4.3vh; }
		.style-line { font-size: 2vh; }
		.beer-desc { font-size: 2.1vh; margin-top: 0.3vh; }
		.stat .val { font-size: 3.5vh; }
		.stat .lbl { font-size: 1.8vh; }
		.price { padding: 0.5vh 1vh; min-width: 7.5vw; }
		.price .vol { font-size: 2.7vh; }
		.price .amt { font-size: 5.2vh; }
		.list { gap: 1.2vh; margin: 0; justify-content: flex-start; }
		/* Przekąski: ten sam odstęp co między piwami */
		.snacks-section { margin-top: 1.2vh; }
		.snacks-grid { gap: 1.2vh; }
		.snack-card { padding: 0.3vh 0.8vw; }
		.snack-name { font-size: 2.6vh; }
		.snack-price { font-size: 4.8vh; }

		/* Odznaki (PREMIERA, WKRÓTCE DOSTĘPNE, LIMITOWANA): absolutnie pozycjonowane w ramce,
		   nie zmieniają paddingu ani wysokości wiersza */
		.row > .premiere-badge,
		.row > .coming-soon-badge,
		.row > .limited-badge { top: 0.6vh; left: auto; right: 39.5vw; padding: 0.3vh 1.2vw; font-size: 2.2vh; }
		/* Czytelność z daleka: gruby tekst, ciemne obramowanie; na pomarańczowym czarny tekst */
		.row > .premiere-badge,
		.row > .coming-soon-badge,
		.row > .limited-badge {
			font-weight: 900; letter-spacing: 0.05vw;
			text-shadow: 0 0.15vh 0 rgba(0,0,0,.7);
		}
		.row > .coming-soon-badge { color: #000; text-shadow: none; }
	</style>
</head>
<body>

<main class="page">
	@include('beerwall.partials.closed_overlay')
	@include('beerwall.partials.loader')

	<section class="list" id="list">

	</section>

	<section class="snacks-section">
		<div class="snacks-grid" id="snacks-list">
			<div class="snack-card">
				<div class="snack-name">Przekąski</div>
				<div class="snack-price">12 zł</div>
			</div>
			<div class="snack-card">
				<div class="snack-name">Woda G/NG 330ml</div>
				<div class="snack-price">10 zł</div>
			</div>
			<div class="snack-card">
				<div class="snack-name">Coca-Cola 330ml</div>
				<div class="snack-price">12 zł</div>
			</div>
			<div class="snack-card">
				<div class="snack-name">Kufel firmowy</div>
				<div class="snack-price">39 zł</div>
			</div></div>
	</section>
</main>

@include('beerwall.partials.scripts', ['tapLimit' => 6])

@include('beerwall.seasonals.halloween')

</body>
</html>
