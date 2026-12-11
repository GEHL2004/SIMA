document.addEventListener("DOMContentLoaded", function () {
    fetch(`/SIMA/auditoria-filtrar-general`)
        .then((response) => response.json())
        .then((data) => {
            // console.log(data);
            let dataD = JSON.parse(data);
            // console.log(dataD);
            let i = 0;
            dataD.forEach((element) => {
                dataD[i]["contador"] = i + 1;
                i++;
            });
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
                        data: "fecha",
                        title: "Fecha",
                        className: "text-center",
                    },
                    {
                        data: "hora",
                        title: "Hora",
                        className: "text-center",
                    },
                    {
                        data: "nombre_user",
                        title: "Usuario",
                        className: "text-center",
                    },
                    {
                        data: "accion",
                        title: "Acción",
                        className: "justify-description td-datatable",
                    },
                    {
                        data: "detalles",
                        title: "Detalles",
                        className: "text-center td-datatable",
                    },
                ],
            };

            // console.log(datos);

            cargar_tabla(datos);
        })
        .catch((error) => {
            console.error(error);
        });
});