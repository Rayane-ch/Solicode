
function calculerTotal(total)
{
	let somme = 0;
	for (let a = 0; a < total.length; a++)
	{
		somme += total[a];
	}
	return somme;
}

function appliquerReduction(total)
{
	let test = calculerTotal(total);
	return test - 50;
}

let panier = [100, 50, 150, 200];

console.log(`total is : ${appliquerReduction(panier)}`);
