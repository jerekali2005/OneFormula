import requests

# Endpoint para obtener información de la carrera actual
response = requests.get('http://ergast.com/api/f1/current/last/results.json')

# Convertir la respuesta a JSON
race_data = response.json()

# Mostrar los datos de la carrera
print(race_data)

# Lista de resultados de la carrera
results = race_data['MRData']['RaceTable']['Races'][0]['Results']

# Mostrar los resultados
for result in results:
    position = result['position']
    driver = result['Driver']['familyName']
    constructor = result['Constructor']['name']
    print(f"Position: {position}, Driver: {driver}, Constructor: {constructor}")


import matplotlib.pyplot as plt

# Coordenadas de ejemplo del circuito (no reales)
circuit_coords = [(0, 0), (1, 2), (2, 3), (3, 1), (4, 0)]

# Separar las coordenadas en listas de X y Y
x_coords, y_coords = zip(*circuit_coords)

# Graficar el circuito
plt.plot(x_coords, y_coords, marker='o')

# Añadir etiquetas y mostrar el gráfico
plt.title('Circuito de F1')
plt.xlabel('X')
plt.ylabel('Y')
plt.show()

import time

while True:
    response = requests.get('http://ergast.com/api/f1/current/last/results.json')
    race_data = response.json()
    results = race_data['MRData']['RaceTable']['Races'][0]['Results']
    
    # Limpiar la pantalla (esto varía según el entorno)
    print('\033[H\033[J')  # Esto es para la terminal de Unix. En Windows usa 'cls'
    
    # Mostrar los resultados
    for result in results:
        position = result['position']
        driver = result['Driver']['familyName']
        constructor = result['Constructor']['name']
        print(f"Position: {position}, Driver: {driver}, Constructor: {constructor}")
    
    # Esperar antes de la próxima actualización
    time.sleep(10)

