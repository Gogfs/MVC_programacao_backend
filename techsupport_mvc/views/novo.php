<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário</title>
    <script src="https://cdn.tailwindcss.com"></script>
<style>
.main{
    width: 480px;
    height: 350px;
    padding: 15px;
    
}

form{
    width: 480px;
    height: 350px;
    border-radius: 10px;

}

#user_input{
    width: 90%;
    border: 2px solid black;
    border-radius: 10px;
}




</style>
</head>

<body class="flex h-screen justify-center items-center bg-slate-200">
    <div class="bg-gray-100 rounded-[10px]">
    <form action="index.php?acao=salvar" method="POST" class="flex flex-col justify-center items-center gap-4">
        <input type="text" id="user_input" name="titulo" placeholder="Título" class="border-2 border-black text-teal-600 p-2  rounded-md" id="user_input">
        <textarea name="descricao" rows="5" maxlength="255" class="border-2 border-blackrounded-[10px] p-2" id="user_input" placeholder="Descrição"></textarea>
            
        <select name="prioridade"  class="border-2 border-black w-2/5 rounded-[10px] p-2" id="user_input">
            <option value="Alta">Alta</option>
            <option value="Média">Média</option>
            <option value="Baixa">Baixa</option>
        </select>

        <div class="flex mt-4 gap-4">
            <button type="reset" class="border-2 border-teal-600 text-teal-600 w-[150px] px-4 py-1 rounded-full transition duration-300 ease-in-out hover:bg-teal-600 hover:text-white">Limpar</button>

            <button type="submit" class="bg-teal-600 text-white w-[200px] px-4 py-1 rounded-full transition duration-300 ease-in-out hover:border-2 border-teal-600 hover:text-teal-600 hover:bg-white">Cadastrar chamado</button>
        </div>
                
    </form>
    </div>
</body>
</html>