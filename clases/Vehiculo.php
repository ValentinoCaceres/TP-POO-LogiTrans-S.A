//Vehiculo (abstract)//


abstract class Vehiculo {
    protected $patente;
    protected $capacidadCarga;
    protected $disponible;
    protected $motor;
    protected $chasis;
    protected $carroceria;

    public function __construct(
        $patente,
        $capacidadCarga,
        $disponible,
        Motor $motor,
        Chasis $chasis,
        Carroceria $carroceria
    ) {
        ...
    }
}