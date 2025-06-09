async function adresseMailValide(adresseMail) {
    try {
        let req = await fetch(`${ROOT_URL}/mail/${adresseMail}/`);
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