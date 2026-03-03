
HH = int(input("Ingrese la hora: "))
MM = int(input("Ingrese los minutos: "))
        
if MM == 0:
    nh = (12 - HH) % 12
    nmin = 0
else:
    nh = (11 - HH) % 12 # Si los minutos no son cero, la hora espejo se calcula restando 1 a la hora original
    nmi = 60 - MM
        
print(f"Hora exacta: {nh:02d}:{nmin:02d}\n")

