
function calculerTotal(liste)
{
	let test = 0;
	for (let a = 0; a < liste.length; a++)
	{
		test += liste[a];
	}
	return test;
}

function calculerAvecTaxe(liste)
{
	let test1 = calculerTotal(liste);
	return test1 * 1.2;
}

let ventes = [40, 100, 60];
console.log(`Total avec taxe : ${calculerAvecTaxe(ventes)}`);
