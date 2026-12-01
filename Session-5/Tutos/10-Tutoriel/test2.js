
function calculerTotal(articles)
{
	let somme = 0;
	for (let a = 0; a < articles.length; a++)
	{
		somme += articles[a];
	}
	return somme;
}

function calculerPrixFinal(articles)
{
	let total = calculerTotal(articles);
	if (total => 500)
	{
		return total - 100;
	}
	else
	{
		return total;
	}
}

let panier = [120, 80, 250, 100];

console.log(`total is : ${calculerPrixFinal(panier)}`);
