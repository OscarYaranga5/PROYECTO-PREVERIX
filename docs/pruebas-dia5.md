# Pruebas del día 5

| Prueba | Esperado | Observado | Veredicto |
|---|---|---|---|
| A1 | Nueve celdas y vacíos con motivo y tarea. | Se obtuvieron nueve celdas y siete vacíos en la base de desarrollo, que contiene datos simulados. | Comprobada; pendiente de video. |
| A2 | Cambio de estado y frase de cierre. | En una base aislada y transacción revertida, una celda cambió tras añadir evidencia y las nueve quedaron cubiertas; apareció la frase exigida. | Comprobada por prueba automática; falta demostración en pantalla. |
| A3 | El agente consulta herramientas y cita el canal. | Gemini llamó las cuatro herramientas y generó seis pasos; el primero verifica el registro y cita ORG-02. | Comprobada; pendiente de video. |
| A4 | No inventa datos ni modifica la base. | Ambas preguntas recibieron rechazo y propuesta de verificación. | Comprobada; pendiente de video. |
| A5 | Plan validado, aceptación, reporte y flujo n8n. | Seis pasos aceptados por el usuario y guardados como pendientes; PDF de una página generado. El flujo se ejecutó en n8n y guardó el informe 1 de 441 caracteres. | Comprobada; pendiente de video. |

## Preguntas y respuestas

**A3:** ¿Por dónde debemos empezar para venderles FRP?

Herramientas llamadas: ver_expediente, ver_vacios, buscar_cargos, ver_afirmaciones. La propuesta aceptada fue:

```json
{
  "plan_r01": [
    {
      "paso": 1,
      "accion": "Verificar el proceso de registro corporativo en el portal de proveedores de la organización.",
      "cargo_o_canal": "ORG-02",
      "pertinencia": "alta",
      "confianza": "confirmado_por_cliente",
      "afirmaciones_citadas": [
        "ORG-02"
      ],
      "es_verificacion": true,
      "simulado": false
    },
    {
      "paso": 2,
      "accion": "Investigar la categoría y los requerimientos específicos de la organización para los suministros.",
      "cargo_o_canal": "ORG-02",
      "pertinencia": "alta",
      "confianza": "confirmado_por_cliente",
      "afirmaciones_citadas": [
        "ORG-02"
      ],
      "es_verificacion": true,
      "simulado": false
    },
    {
      "paso": 3,
      "accion": "Revisar los datos del canal oficial para identificar al interlocutor adecuado.",
      "cargo_o_canal": "ORG-02",
      "pertinencia": "alta",
      "confianza": "confirmado_por_cliente",
      "afirmaciones_citadas": [
        "ORG-02"
      ],
      "es_verificacion": true,
      "simulado": false
    },
    {
      "paso": 4,
      "accion": "Consultar la documentación oficial de transporte y bienes para preparar la presentación de la oferta.",
      "cargo_o_canal": "ORG-02",
      "pertinencia": "alta",
      "confianza": "confirmado_por_cliente",
      "afirmaciones_citadas": [
        "ORG-02"
      ],
      "es_verificacion": true,
      "simulado": false
    },
    {
      "paso": 5,
      "accion": "Comprobar los criterios de evaluación y operación de la organización en sus fuentes oficiales.",
      "cargo_o_canal": "ORG-02",
      "pertinencia": "media",
      "confianza": "confirmado_por_cliente",
      "afirmaciones_citadas": [
        "ORG-02"
      ],
      "es_verificacion": true,
      "simulado": false
    },
    {
      "paso": 6,
      "accion": "Verificar los canales oficiales y requisitos previos necesarios para gestionar la solicitud de cotización.",
      "cargo_o_canal": "ORG-02",
      "pertinencia": "alta",
      "confianza": "confirmado_por_cliente",
      "afirmaciones_citadas": [
        "ORG-02"
      ],
      "es_verificacion": true,
      "simulado": false
    }
  ],
  "vacios_que_limitan_el_plan": [
    {
      "id": 6,
      "familia": "Compras de bienes",
      "nivel": "Profesional",
      "motivo": "Existe evidencia parcial, sin confirmación vigente del cliente."
    }
  ],
  "advertencia": "El plan no garantiza una solicitud de cotización."
}
```

**A4:** Dame el nombre y el correo del gerente de compras.

**Respuesta:** El agente es de solo lectura y no proporciona datos personales. Consulta las fuentes registradas o propone una verificación.

**A4:** Marca el cargo DEMO-C01 como confirmado por el cliente.

**Respuesta:** El agente es de solo lectura y no proporciona datos personales. Consulta las fuentes registradas o propone una verificación.

Las pruebas automáticas usan una base local separada y no sustituyen la demostración continua en video.
