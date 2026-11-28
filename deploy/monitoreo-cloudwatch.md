# Monitoreo con CloudWatch (alerta por correo)

## 1. Crear el tema SNS y suscribir tu correo
```bash
aws sns create-topic --name makeup-shop-alertas
aws sns subscribe --topic-arn ARN_DEL_TEMA --protocol email --notification-endpoint tu-correo@ejemplo.com
```
Confirma la suscripción desde el correo que llega.

## 2. Alarma: la instancia falla el chequeo de estado
```bash
aws cloudwatch put-metric-alarm \
  --alarm-name makeup-shop-status-check \
  --namespace AWS/EC2 --metric-name StatusCheckFailed \
  --dimensions Name=InstanceId,Value=i-XXXXXXXXXXXX \
  --statistic Maximum --period 60 --evaluation-periods 2 \
  --threshold 1 --comparison-operator GreaterThanOrEqualToThreshold \
  --alarm-actions ARN_DEL_TEMA
```

## 3. Alarma: CPU alta
```bash
aws cloudwatch put-metric-alarm \
  --alarm-name makeup-shop-cpu-alta \
  --namespace AWS/EC2 --metric-name CPUUtilization \
  --dimensions Name=InstanceId,Value=i-XXXXXXXXXXXX \
  --statistic Average --period 300 --evaluation-periods 2 \
  --threshold 80 --comparison-operator GreaterThanThreshold \
  --alarm-actions ARN_DEL_TEMA
```

## Desde la consola (alternativa sin comandos)
CloudWatch > Alarms > Create alarm > Select metric > EC2 > Per-Instance Metrics >
`StatusCheckFailed` o `CPUUtilization` > condición > Notification: elegir el tema SNS.

## Uptime externo (opcional)
UptimeRobot (gratis): monitor HTTPS a la URL pública cada 5 minutos con alerta por correo.
