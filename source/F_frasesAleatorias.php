<?php
    
function escolherFrase(){
	
    
$frases = [
    // Frases originais
    "Se você chorar no espaço, as suas lágrimas ficam coladas no seu rosto.",
    "O para-quedas foi inventado por um homem que não tinha medo de voar, mas tinha pânico de cair.",
    "Estou em uma dieta rigorosa: cortei a realidade e aumentei as expectativas.",
    "O coração de uma baleia-azul é do tamanho de um carro Fusca.",
    "Se o mundo é redondo, por que as pizzas vêm em caixas quadradas?",
    "As vacas têm melhores amigas e ficam estressadas quando são separadas.",
    "Rir durante o dia ajuda a queimar calorias e melhora a qualidade do sono.",
    "Se dirigir não corra, se correr me avise para eu sair da frente.",
    "O mel é o único alimento que nunca estraga; você poderia comer um mel de 3 mil anos.",
    "Dizem que o trabalho dignifica o homem, mas o salário é que paga as contas.",
    "Os flamingos só conseguem comer de cabeça para baixo.",
    "Minha paciência é igual ao sinal do Wi-Fi gratuito: oscila muito e some do nada.",
    "Se você espirrar com muita força, pode fraturar uma costela.",
    "Tudo na vida passa, menos a minha vontade de ganhar na loteria sem jogar.",
    "Os dentes dos castores nunca param de crescer; eles precisam roer madeira para gastá-los.",
    "O primeiro produto a ter um código de barras escaneado foi um chiclete Wrigley\'s.",
    "Minha carteira é igual a uma cebola: quando eu abro, dá vontade de chorar.",
    "O suor do hipopótamo é cor-de-rosa e funciona como filtro solar natural.",
    "Não sou preguiçoso, apenas estou no modo de economia de energia.",
    // Novas frases adicionadas
    "O polvo tem três corações e sangue azul, o que explica por que ele é tão dramático.",
    "Minha conta bancária está igual à minha bateria do celular: sempre em 1% quando eu mais preciso.",
    "As árvores se comunicam por uma rede subterrânea de fungos, o que significa que elas têm mais amigos do que eu.",
    "Eu não sou indeciso, só estou considerando todas as opções que vão dar errado.",
    "O planeta Vênus gira ao contrário do resto dos planetas; deve ser parente de alguém que eu conheço.",
    "Se o tempo cura tudo, por que a minha segunda-feira ainda dói tanto?",
    "O estômago de um tubarão pode funcionar como uma lixeira flutuante.",
    "Eu não perco as coisas, eu apenas as escondo muito bem de mim mesmo.",
    "Os polvos conseguem abrir potes de vidro, o que é humilhante para algumas pessoas.",
    "Minha meta de vida é ser tão rico a ponto de esquecer de olhar a fatura do cartão.",
    "Uma nuvem comum pesa cerca de 500 toneladas, o equivalente a cem elefantes.",
    "Se a preguiça fosse esporte olímpico, eu ia querer que alguém fizesse a medalha por mim.",
    "Os gatos passam cerca de 70% da vida dormindo, o que eu considero um ótimo plano de carreira.",
    "O olho de um avestruz é maior do que o seu cérebro, o que explica muita coisa no reino animal.",
    "Eu não adio as coisas, eu deixo para o meu eu do futuro resolver, e ele me odeia por isso.",
    "O som não viaja no vácuo, mas as fofocas viajam a uma velocidade impressionante na Terra.",
    "As bananas são naturalmente radioativas, mas você teria que comer dez milhões delas de uma vez para dar problema.",
    "Minha força de vontade é igual à minha vontade de ir à academia na segunda-feira chuvosa.",
    "O golfinho dorme com um olho aberto e metade do cérebro ligado; eu faço isso só que cansado.",
    "Se a vida te der limões, não faça limonada — cobre o aluguel do espaço onde eles estão crescendo.",
    // Mais 20 frases adicionadas
    "Se a paciência fosse um dom, a minha já teria sido devolvida por defeito de fábrica.",
    "O caracol conseguiu dormir por até três anos seguidos, o que parece um sonho inalcançável.",
    "Minha energia social acaba mais rápido do que a bateria de um celular antigo usando GPS.",
    "Os pinguins se ajoelham para fazer uma serenata às suas parceiras, e eu não consigo nem mandar um áudio de 10 segundos.",
    "Eu não erro, eu apenas descubro jeitos criativos que não funcionam.",
    "O cérebro humano usa cerca de 20% da nossa energia, o que explica por que eu fico cansado só de pensar.",
    "Minha vida financeira está em um relacionamento sério com o parcelamento em 12 vezes.",
    "As formigas não têm pulmões, mas conseguem levantar até 50 vezes o próprio peso — ou seja, são melhores do que eu na academia.",
    "Se o dinheiro não traz felicidade, pode depositar a tristeza aqui que eu aguento.",
    "O camaleão consegue mover os olhos para dois lados ao mesmo tempo, ótimo para fingir que está prestando atenção em duas coisas.",
    "Eu não estou atrasado, o universo é que está correndo mais rápido do que o combinado.",
    "Os coalas dormem até 22 horas por dia, um estilo de vida que eu respeito profundamente.",
    "Se a grama do vizinho é mais verde, a culpa é da conta de água dele que eu não pago.",
    "O coração de um camarão fica localizado na cabeça dele, o que explica algumas decisões que a gente toma.",
    "Minha relação com a dieta é baseada em \"amanhã eu começo de verdade\".",
    "A água-viva não tem cérebro, coração ou ossos, o que prova que é possível viver sem nenhum drama.",
    "Eu não tenho falta de foco, eu apenas tenho muitos interesses aleatórios ao mesmo tempo.",
    "Os elefantes conseguem ouvir com os pés, o que deve ser ótimo para não ouvir barulho de vizinho.",
    "Minha lista de \"coisas para fazer hoje\" é um livro de ficção científica muito bem escrito.",
    "Se a vida te der uma segunda chance, aproveita e não acorda cedo na segunda-feira."
];


    
    $numFrases = COUNT($frases);
    $numAleatorio = rand(1,$numFrases);
    $escolha = $frases[$numAleatorio];
    
    return $escolha;
    
}