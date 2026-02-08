const API_URL = 'http://localhost/PHP-API-Rurouni/api/controllers/personajeController.php';

// Obtener elementos del DOM
const personajesContainer = document.getElementById('personajes-container');
const addPersonajeForm = document.getElementById('add-personaje-form');
const modifyPersonajeForm = document.getElementById('modify-personaje-form');
const deletePersonajeForm = document.getElementById('delete-personaje-form');

// Función para cargar personajes
async function cargarPersonajes() {
    try {
        const response = await fetch(`${API_URL}?op=GetAll`);
        const data = await response.json();

        personajesContainer.innerHTML = '';
        if (data.data) {
            data.data.forEach(personaje => {
                const div = document.createElement('div');
                div.innerHTML = `
                    ${personaje.id} -
                    <strong>${personaje.nombreCompleto}</strong> 
                    - ${personaje.edad} años 
                    - ${personaje.altura} cm 
                    - ${personaje.peso} kg
                `;
                personajesContainer.appendChild(div);
            });
        } else {
            personajesContainer.innerHTML = 'No hay personajes disponibles.';
        }
    } catch (error) {
        console.error('Error al cargar personajes:', error);
    }
}

// Función para agregar un personaje
addPersonajeForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const nuevoPersonaje = {
        nombreCompleto: document.getElementById('nombre').value,
        edad: parseInt(document.getElementById('edad').value),
        altura: parseInt(document.getElementById('altura').value),
        peso: parseInt(document.getElementById('peso').value),
    };

    try {
        const response = await fetch(`${API_URL}?op=Insert`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(nuevoPersonaje),
        });

        if (response.ok) {
            alert('Personaje agregado correctamente');
            cargarPersonajes(); // Actualizar la lista
            addPersonajeForm.reset(); // Limpiar el formulario
        } else {
            const error = await response.json();
            alert(error.error || 'Error al agregar el personaje');
        }
    } catch (error) {
        console.error('Error:', error);
    }
});

// Función para modificar un personaje
modifyPersonajeForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const personajeModificado = {
        id: parseInt(document.getElementById('idMod').value),
        nombreCompleto: document.getElementById('nombreMod').value,
        edad: parseInt(document.getElementById('edadMod').value),
        altura: parseInt(document.getElementById('alturaMod').value),
        peso: parseInt(document.getElementById('pesoMod').value),
    };

    try {
        const response = await fetch(`${API_URL}?op=Update`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(personajeModificado),
        });

        if (response.ok) {
            alert('Personaje modificado correctamente');
            cargarPersonajes(); // Actualizar la lista
            modifyPersonajeForm.reset(); // Limpiar el formulario
        } else {
            const error = await response.json();
            alert(error.error || 'Error al modificar el personaje');
        }
    } catch (error) {
        console.error('Error:', error);
    }
});

// Función para eliminar un personaje
deletePersonajeForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const id = parseInt(document.getElementById('idEliminar').value);

    try {
        const response = await fetch(`${API_URL}?op=Delete`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id }),
        });

        if (response.ok) {
            alert('Personaje eliminado correctamente');
            cargarPersonajes(); // Actualizar la lista
            deletePersonajeForm.reset(); // Limpiar el formulario
        } else {
            const error = await response.json();
            alert(error.error || 'Error al eliminar el personaje');
        }
    } catch (error) {
        console.error('Error:', error);
    }
});

// Cargar los personajes al inicio
cargarPersonajes();