<?php
declare(strict_types=1);

/** Monta parâmetros; não realiza chamadas de rede. */
function prepararConsulta(array $args): array
{
    if (($args[0] ?? '')!=='ip') throw new InvalidArgumentException('Escolha ip.');
    $ip=trim($args[1] ?? '');
    if (filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE)===false) throw new InvalidArgumentException('Informe IPv4 ou IPv6 público válido.');
    return ['osint_ipintel',['ip'=>$ip]];
}
