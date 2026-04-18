async function exportExcel(){
    try {
        const response = await fetch('export_excel.php');
        if(!response.ok){
            throw new Error("Error al generar el archivo");
        }

        const blob = await response.blob();
        const  url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'usuarios.xlsx';
        document.body.appendChild(a);
        a.click();
        a.remove();
        window.URL.revokeObjectURL(url);
    } catch (error) {
        console.log(error);
        alert('Error al descargar al archivo');
    }
}