const datos = {
    id_tabla: "#tabla",
    data: dataD,
    columns: [
        {
            data: "contador",
            title: "#",
            className: "text-center",
        },
        {
            data: "Nombres_Apellidos",
            title: "Nombres y Apellidos",
            className: "text-center td-datatable",
        },
        {
            data: "NumColegio",
            title: "N° de Colegio",
            className: "text-center td-datatable",
        },
        {
            data: "Cedula",
            title: "Cédula",
            className: "text-center td-datatable",
        },
        {
            data: "Acciones",
            title: "Acciones",
            className: "text-center",
        },
    ],
};

cargar_tabla(datos);

// Funcionamiento de Eliminar Médico

function eliminar(id_medico) {
    Swal.fire({
        icon: "question",
        title: "Está seguro de eliminar este Médico?",
        showDenyButton: true,
        confirmButtonText: "Si, eliminar médico",
        confirmButtonColor: "#28A745",
        denyButtonText: "Cancelar",
        reverseButtons: "true",
    }).then((respuesta) => {
        if (respuesta.isConfirmed) {
            window.location.href = "/SIMA/medicos-delete/" + id_medico + "_0";
        }
    });
}
