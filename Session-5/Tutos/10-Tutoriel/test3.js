
function compterBonsRounds(listeRounds)
{
	let compteur = 0;
	for (let a = 0; a <= listeRounds.length; a++)
	{
		if (listeRounds[a] >= 3)
		{
			compteur++;
		}
	}
	return compteur;
}

function evaluerPerformance(listeRounds)
{
	let bonsRounds = compterBonsRounds(listeRounds);
	if (bonsRounds >= 3)
	{
		return "MVP - Performance Excellente";
	}
	else
	{
		return "Performance Moyenne";
	}
}

let rounds = [1, 4, 0, 3, 5, 2];

console.log(`Total is: ${evaluerPerformance(rounds)}`);


