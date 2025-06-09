async function adresseMailValide(adresseMail) {
    try {
        let req = await fetch(`${ROOT_URL}/mail/${encodeURI(adresseMail)}/`);
        let data = await req.json();
        if (data["error"] === 'undefined') {
            return true;
        }
        return false;
    } catch (error) {
        console.log(error);
        return false
    }
}

async function loginValide(login) {
    try {
        let req = await fetch(`${ROOT_URL}/login/${login}/`);
        let data = await req.json();
        if (data["error"] === 'undefined') {
            return true;
        }
        return false;
    } catch (error) {
        console.log(error);
        return false
    }
}

/**
 * Affiche les cartes correspondant à chacune des espèces apparaissant dans la chaîne d'évolution de l'espèce passée en paramètre
 * 
 * @param nameOrIndex espèce de départ de la chaîne d'évolution
 */
async function addEvolutionChain(nameOrIndex) {
    try {
        let req = await fetch(`${ROOT_URL}/pokemon-species/${nameOrIndex}/`);
        let data = await req.json();
        let req2 = await fetch(data.evolution_chain["url"]);
        let data2 = await req2.json();
        let list = getSpeciesNames(data2.chain);
        for (let pokemonName of list) {
            await addPokemon(pokemonName);
        }
    } catch (error) {
        console.log(error)
    }
}
