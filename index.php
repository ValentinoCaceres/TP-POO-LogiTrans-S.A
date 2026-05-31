//Index

$motor = new Motor(...);
$chasis = new Chasis(...);
$carroceria = new Carroceria(...);

$camion = new Camion(...);
$utilitario = new Utilitario(...);
$refrigerado = new VehiculoRefrigerado(...);
$externo = new VehiculoExterno(...);

$flota = new Flota();

$flota->agregarVehiculo($camion);
$flota->agregarVehiculo($utilitario);
$flota->agregarVehiculo($refrigerado);
$flota->agregarVehiculo($externo);