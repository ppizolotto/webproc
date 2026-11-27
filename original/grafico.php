<html>
<head>
<title>GRAFICO DE INSCRITOS</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
<?
include ("conexao.php");
// verificação de quantos cursos a registrado no banco
// fim da contagem de quantos cursos há no banco
//inicio da escrita na tela.
?>
<table width="100%">
<tr>
<td><table width="100%">
<tr>
<td><img src="imagens/logocac.png" width="700" height="83"></td>
</tr><tr>
<td><table width="100%">
<?
$sql = "SELECT DISTINCT(escolha_curso) FROM candidato";
$res = mysql_query($sql)
or die ("Não Foi Possivel Conectar ao Banco");
while ($row = mysql_fetch_array($res))
{
$curso = $row['escolha_curso'];
$sql1 = "SELECT * FROM candidato WHERE escolha_curso='".$curso."'";
$res1 = mysql_query($sql1);
$cursos = mysql_num_rows($res1);
$sql2 ="SELECT vagas FROM cursos WHERE nome_curso = '".$curso."'";
$res2 = mysql_query($sql2);
while ($linha=mysql_fetch_array($res2))
{
$vagas = $linha["vagas"];
$contador = $cursos / $vagas;
$contador = number_format($contador, 2);
?>
<tr valign="middle">
<td colspan="7"><div align="left"><img src="imagens/seta2.gif" width="15" height="15" align="absmiddle">&nbsp;<font size="1" face="Verdana, Arial, Helvetica, sans-serif"><b><? echo $curso; ?></b></font></td>
</tr>
<tr>
<td width="7%"><div align="right"><font size="1" face="Verdana, Arial, Helvetica, sans-serif">Inscritos:&nbsp;</font></div></td>
<td width="7%" style="border:1 outset #e6e6e6;"><div align="center"><font size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;<b><? echo "00".$cursos; ?></b></font></div></td>
<td width="7%"><div align="right"><font size="1" face="Verdana, Arial, Helvetica, sans-serif">Vagas:&nbsp;</font></div></td>
<td width="7%" style="border:1 outset #e6e6e6;"><div align="center"><font size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;<b><? echo $vagas; ?></b></font></div></td>
<td width="7%"><div align="right"><font size="1" face="Verdana, Arial, Helvetica, sans-serif">&Iacute;ndice:&nbsp;</font></div></td>
<td width="7%" style="border:1 outset #e6e6e6;"><div align="center"><font size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;<? echo "<b>".$contador."</b>"; ?></font></div></td>
<td width="58%"><font size='1' face='Verdana, Arial, Helvetica, sans-serif'>Candidatos Por Vaga</font></td>
</tr>
<tr>
<td align='right' valign='middle' width='7%'>
<?
if ($curso == 'TÉCNICO EM INFORMÁTICA E ENSINO MÉDIO (3 ANOS)')
{
echo "<img src='imagens/computador.png' width='20' height='20'>&nbsp;<img src='imagens/caderno.png' width='20' height='20'>";
}
if ($curso =='TÉCNICO EM AGROPECUÁRIA E ENSINO MÉDIO (3 ANOS)')
{
echo "<img src='imagens/trator3.png' width='31' height='20'>&nbsp;<img src='imagens/caderno.png' width='20' height='20'>";
}
if ($curso == 'TÉCNICO EM INFORMÁTICA (2 ANOS)')
{
echo "<img src='imagens/computador.png' width='20' height='20'>";
}
if ($curso == 'TÉCNICO EM AGROPECUÁRIA (2 ANOS)')
{
echo "<img src='imagens/trator3.png' width='31' height='20'>";
}
if ($curso == 'TÉCNICO EM MEIO AMBIENTE (1 ANO)')
{
echo "<img src='imagens/meioambiente.png' width='20' height='20'>";
}
if ($curso == 'TÉCNICO EM TRANSAÇÕES IMÓBILIARIAS (1 ANO E MEIO)')
{
echo "<img src='imagens/edfcasa.png' width='20' height='20'>";
}
?>
</td>
<td colspan="7" align='left'><img src='imagens/barra_limpa_comprida.png' width='<? echo $cursos; ?>' height='20' align='absmiddle'></td>
</tr>
<?
}
}
?>
</table>
</td></tr>
</table>
<tr><td height="20" colspan="2"><div align="right"><a href="javascript:history.back()"><img src="imagens/voltar.png" width="20" height="20" border="0" align="absmiddle"></a>&nbsp;<a href="encerra.php?acao=volta"><img src="imagens/porta.gif" width="30" height="30" border="0" align="absmiddle"></a></div></td></tr>
<tr><td height="20" colspan="2" style="border: 1 solid #e6e6e6;"><div align="center"><font color='#000000' size='1' face='Verdana, Arial, Helvetica, sans-serif'>Universidade Federal de Santa catarina - Colégio Agricola de Camboriú - WEBPROC</font></div></td></tr></table>
</table>
</body>
</html>
