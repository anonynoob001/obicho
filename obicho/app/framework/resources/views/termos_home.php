<?php $this->extends('dashboard', ['title' => $title]); ?>

<style>
.header-signup {
  margin: 10px 0 30px;
  width: 100%;
}

.header-signup h1 {
    color: #f2f2f2;
    font-size: 2.5rem;
    text-shadow: 0 0px 30px #FDD880;
}
.header-signup h2 {
  color: #f2f2f2;
  font-size: 1rem;
  font-weight: 300;
  margin: 10px 0;
}
p.header-signup {
  color: #FDD880 !important;
}


.container-home .container-complete-signup {
  text-align: center;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
  color: #fff;
  margin: 30px auto 15px;
}

.container-home .container-complete-signup p a {
  color: var(--primary);
}

.container-home .btn-signup {
  margin: 15px;
  width: 100%;
  background: var(--primary);
  padding: 20px;
  border-radius: 5px;
  font-size: 1.5rem;
  font-weight: 700;
}

.container-home .message-error {
  background: var(--danger);
  width: 100%;
  color: #fff;
  padding: 20px;
  text-align: center;
  margin: 30px 0 0;
}

/* TERMOS, PRIVACIDADE, POLITICA, ETC... */
.container-mania {
  background-size: 300% 300%;
  animation: gradient 10s ease infinite;
  padding: 20px;
  min-height: 50vh;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
}

.content-mania {
  flex-direction: column;
}
</style>
</center>
<div class="container mx-auto max-w-[1280px] h-full p-3 sm:p-6"  style="
    width: 80%;
    margin-left: 10%;
"><div class="undefined flex flex-col w-full gap-2 justify-center items-center"><h1 class="font-medium text-[20px] text-center header-signup">Termos de Uso</h1><p class="text-[12px] sm:text-[15px] font-light text-center"></p></div><div id="terms" class="ps-6 pe-3 tracking-widest leading-relaxed text-sm decoration-inherit"><div><ol>
<li>
<p class="header-signup">Introdução</p>
<ul>
<li style="list-style-type: disc;">
<p>Você deve ler cuidadosamente os Termos e Condições antes de se Registrar</p>
</li>
<li style="list-style-type: disc;">
<p>Solicitamos que você examine atentamente estes Termos, pois constituem um contrato legal obrigatório entre você, como nosso Cliente, e o Pule Da Sorte. Ao criar uma conta ("Cadastro") e utilizar o Serviço, você aceita estar sujeito a estes Termos, bem como a quaisquer alterações que possam ser feitas periodicamente.</p>
</li>
</ul>
</li>
<li>
<p class="header-signup">Alterações nos Termos</p>
<ul>
<li style="list-style-type: disc;">
<p>O site <strong>Pule Da Sorte</strong> reserva o direito de modificar os termos a qualquer momento.</p>
</li>
</ul>
</li>
<li>
<p>Privacidade de Dados</p>
<ul>
<li style="list-style-type: disc;">
<p>As informações que você fornecer serão mantidas em sigilo e tratadas de acordo com estes Termos e nossa Política de Privacidade.</p>
</li>
<li style="list-style-type: disc;">
<p>Manteremos a confidencialidade da identidade de qualquer usuário que utilize os nossos serviços, exceto quando a divulgação for legalmente requerida por autoridades competentes, como órgãos reguladores, forças policiais (por exemplo, em casos de investigação de fraude ou lavagem de dinheiro), ou por instituições financeiras, como bancos e fornecedores de serviços de pagamento, ou conforme autorizado ocasionalmente em conformidade com a nossa Política de Privacidade.</p>
</li>
</ul>
</li>
<li>
<p class="header-signup">Registro de Conta</p>
<ul>
<li style="list-style-type: disc;">
<p>O site <strong>Pule Da Sorte</strong> permite apenas clientes com mais de 18 anos e apenas um registro por cliente.</p>
</li>
<li style="list-style-type: disc;">
<p>Você deve garantir que está em um país onde é permitido legalmente utilizar o serviço.</p>
</li>
<li style="list-style-type: disc;">
<p>Como parte do processo de registro, você deve criar um nome de usuário e uma senha para login no site.</p>
</li>
<li style="list-style-type: disc;">
<p>Você deve inserir todas as informações obrigatórias no formulário de registro tais como, Nome, Email, celular, data de nascimento entre outras.</p>
</li>
<li style="list-style-type: disc;">
<p>Caso o endereço de email e/ou telefone não sejam válidos, a sua conta será suspensa até que esses dados sejam fornecidos.</p>
</li>
<li style="list-style-type: disc;">
<p>É da sua inteira responsabilidade garantir que as informações fornecidas são verdadeiras e corretas.</p>
</li>
<li style="list-style-type: disc;">
<p>Caso o site <strong>Pule Da Sorte</strong> detecte que uma conta de cliente é gerenciada por um menor de idade, esta será imediatamente encerrada, as apostas serão consideradas nulas e os depósitos serão reembolsados.</p>
</li>
<li style="list-style-type: disc;">
<p>Reservamo-nos o direito de recusar um registro, sem qualquer obrigação de comunicar o motivo.</p>
</li>
<li style="list-style-type: disc;">
<p>Todas as contas estão sujeitas a um fechamento imediato caso se verifique que você tem várias contas registradas conosco. Isso inclui pessoas conectadas, terceiros agindo em seu nome, parentes, afiliados, etc.</p>
</li>
<li style="list-style-type: disc;">Em caso de inatividade da conta por um período de 1 ano, está será encerrada e seu saldo poderá ser retido para uma instituição de caridade.</li>
</ul>
</li>
<li>
<p class="header-signup">Apostas&nbsp;</p>
<ul>
<li style="list-style-type: disc;">
<p>As apostas que dependem do resultado das loterias, devem ser realizadas até 30min antes do horário previsto.</p>
</li>
<li style="list-style-type: disc;">
<p>As apostas ganhas, podem entrar em&nbsp;análise, segundo nossos critérios internos para evitar possíveis erros ou fraude.&nbsp;Neste caso, esta será liberada no prazo de até 24h úteis.</p>
</li>
</ul>
</li>
<li>
<p class="header-signup">Depósitos e Saques</p>
<ul>
<li style="list-style-type: disc;">
<p>Os depósitos e saques são efetuados através de PIX</p>
</li>
<li style="list-style-type: disc;">
<p>As transações são imediatas, exceto as que requerem uma verificação, segundo nossos critérios internos de&nbsp;antifraude. Neste caso, esta será liberada no prazo de até 24h úteis.</p>
</li>
</ul>
</li>
<li>
<p class="header-signup">Erros</p>
<ul>
<li style="list-style-type: disc;">
<p>Empenhamo-nos ao máximo para assegurar a precisão na publicação dos resultados. Contudo, caso ocorra um erro, seja por falha humana ou problemas técnicos, que resulte na premiação equivocada de um jogo, nos reservamos o direito de revogar ou invalidar tal jogo, ou revogar ou invalidar jogos subsequentes que tenham sido realizados após a divulgação de um resultado incorreto que afete esses jogos.</p>
</li>
<li style="list-style-type: disc;">
<p>A empresa se reserva o direito de reajustar ou corrigir os resultados publicados, até 12 horas após a sua divulgação, exclusivamente em casos de erros humanos, falhas do sistema ou equívocos provenientes da fonte de referência dos resultados.</p>
</li>
</ul>
</li>
<li>
<p class="header-signup">Jogo Responsável</p>
<ul>
<li style="list-style-type: disc;">
<p>Jogue com moderação e de forma responsável.</p>
</li>
<li style="list-style-type: disc;">
<p>O cliente tem o direito de se auto excluir a qualquer momento, seguindo as instruções e termos do e-mail enviado.&nbsp;</p>
</li>
<li style="list-style-type: disc;">
<p>O site <strong>Pule Da Sorte</strong> não se responsabiliza pela abertura de uma nova conta efetuada pelo indivíduo que se auto excluiu.&nbsp;</p>
</li>
<li style="list-style-type: disc;">
<p>O site <strong>Pule Da Sorte</strong> reserva o direito de encerrar essa conta em violação da regra de auto exclusão a qualquer momento, reservando o direito de reter todos bônus, ganhos acumulados e apostas grátis obtidos de forma fraudulenta.</p>
</li>
</ul>
</li>
<li>
<p class="header-signup">Conduta do Usuário</p>
<ul>
<li style="list-style-type: disc;">
<p>O site <strong>Pule Da Sorte</strong> reserva o direito de restringir o acesso de qualquer jogador ao site e/ou aplicativo sem aviso prévio. Nesse caso, o saldo total será pago caso não existam suspeitas de comportamento fraudulento.</p>
</li>
<li style="list-style-type: disc;">
<p>O usuário garante que tem mais de 18 anos, é uma pessoa física, participa nos jogos em seu nome e declara que todos os dados fornecidos são verdadeiros.</p>
</li>
</ul>
</li>
<li>
<p class="header-signup">Menores de idade</p>
<ul>
<li style="list-style-type: disc;">
<p>Se suspeitamos que algum usuário é menor de idade ou era quando realizou qualquer atividade no nosso site, sua conta será suspensa de imediato e todos os créditos da sua conta serão retidos.</p>
</li>
</ul>
</li>
<li>
<p class="header-signup">Privacidade de dados</p>
<ul>
<li style="list-style-type: disc;">
<p>A informação fornecida por você será protegida e tratada de acordo com estes Termos e a Política de Privacidade</p>
</li>
</ul>
</li>
<li>
<p class="header-signup">Suporte</p>
<ul>
<li style="list-style-type: disc;">
<p>O site Pule Da Sorte possui um suporte das 9h às 17h (horário comercial), através do número +55 (85) 99933-8873</p>
</li>
</ul>
<p>&nbsp;</p>
</li>
</ol></div></div></div>
  </center>