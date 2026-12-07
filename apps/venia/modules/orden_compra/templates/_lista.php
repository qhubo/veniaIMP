<?php $modulo = 'orden_compra'; ?>
<?php if ($id) { ?>
<?php echo  $orden->getEstatus() ?>
<?php } ?>
<?php if ($id) { ?>
    <!--<div class="row">
                        <div class="col-lg-10"></div>
                            <div class="col-lg-2">				
                                    <div class="kt-input-icon kt-input-icon--left">
                                        <input type="text" class="form-control" placeholder="Buscar..." >
                                        <span class="kt-input-icon__icon kt-input-icon__icon--left">
                                            <span><i class="la la-search"></i></span>
                                        </span>
                                    </div>
                            </div>
                        </div>-->
<?php } ?>
    <table class="table table-bordered "  style="padding:1px !important;" >
    <thead class="flip-content">
        <tr class="active">
            <th  align="center"><span class="kt-font-success"># </span></th>
            <th  align="center"><span class="kt-font-success">Producto /  Servicio </span></th>
            <th  align="center"><span class="kt-font-success">Descripción </span></th>
            <th  align="center"><span class="kt-font-success">Cantidad </span></th>
            <th  align="center"><span class="kt-font-success">Valor Unitario </span></th>

            <th  align="center"><span class="kt-font-success">Valor Total <?php //echo $orden->getEstatus(); ?></span></th>
               <?php if ($orden) { ?>
            <?php  if ($orden->getEstatus()=="Autorizado") {  ?>
 
            <th>Costo <br> Promedio</th>
           <?php } ?> 
            <?php } ?>
            <th></th>

        </tr>
    </thead>
    <?php if ($id) { ?>
        <tbody>
            <?php $can = 0; ?>
            <?php $grantotal = 0; ?>
            <?php foreach ($listado as $registro) { ?>
                <?php $lista = $registro; ?>
                <?php $can++; ?>
                <?php $pid = $lista->getId(); ?>
                <?php $can = $lista->getCantidad(); ?>
                <?php $val = $lista->getValorUnitario(); ?>
                <?php $total = $lista->getValorUnitario() * $can; ?>
                <?php $grantotal = $total + $grantotal; ?>
                <?php $detalle = $lista->getObservaciones(); ?>

                <tr>
                    <td  rowspan="2" ><?php echo $can; ?> </td>
                    <td style="padding: 0.1rem !important;"><?php
                        if ($registro->getProductoId()) {
                            echo $registro->getProducto()->getCodigoSku();
                        }
                        ?>
                        <?php
                        if ($registro->getServicioId()) {
                            echo $registro->getServicio()->getCodigo();
                        }
                        ?></td>    
                    <td style="padding: 0.1rem !important;"><?php echo $registro->getDetalle(); ?></td>    
                          <td><?php //echo $registro->getCantidad();   ?>
                        <input min="1"   class="form-control xlarge" value="<?php echo $can ?>"  id="consulta_numero_<?php echo $pid ?>"  
                               name="consulta[numero_<?php echo $pid ?>]" onkeypress='validate<?php echo $pid ?>(event)' >
                    </td>
                    <td style="padding: 0.1rem !important;"><?php //echo $registro->getValorUnitario();   ?>
                        <input    class="form-control " value="<?php echo $val ?>" type="number" step="any" id="consulta_valor_<?php echo $lista->getId() ?>"  
                                  name="consulta[valor_<?php echo $lista->getId() ?>]" onkeypress='validateX<?php echo $lista->getId() ?>(event)' >
   
                                <?php  if ($orden->getEstatus() !="Autorizado") {  ?>
                        <?php if ( $lista->getProductoId()) { ?>
                                 <span style="font-size:10px; display: block">  <?php echo $lista->getProducto()->getCostoProveedor(); ?> </span>
          
                                <?php } ?>
                                <?php } ?>
                    </td>    
                  
                    <td style="padding: 0.1rem !important;"><?php //echo $registro->getValorTotal();   ?>
                        <div  align="right" class="total_<?Php echo $pid ?>" id="total_<?Php echo $pid ?>"><?php echo number_format($total, 2); ?></div>


                    </td>  
                                         <?php if ($orden) { ?>
            <?php  if ($orden->getEstatus() =="Autorizado") {  ?>
     
            
               <th  style="background-color:#ebedf2">    
                 <input  class="form-control" value="<?php echo $lista->getCostoPromedio(); ?>" data="<?php echo $pid ?>" placeholder="<?php echo $lista->getCostoActual(); ?>"  id="costo_<?php echo $pid ?>" name="costo_<?php echo $pid ?>"  > 
 <?php if ( $lista->getProductoId()) { ?>               
  <?php if ( $lista->getProducto()->getExistencia()) { ?> <span style="font-size:10px; display: block"> Existencia  <?php echo $lista->getProducto()->getExistencia(); ?> </span> <?php } ?>

                    <span style="font-size:10px; display: block">  Costo Actual <?php echo $lista->getProducto()->getCostoProveedor(); ?> </span>
               </th>
                 <?php } ?>
           <?php } ?> 
                <?php } ?> 
                    <td rowspan="2" style="padding-top:45px;">   <a href="<?php echo url_for($modulo . '/eliminaLinea?id=' . $pid) ?>" class="btn btn-sm  btn-danger" > <i class="fa fa-trash"></i>  </a></td>

                </tr>

                <tr  <?php if (($can % 2) == 0) { ?>  style="background-color:#ebedf2"  <?php } ?> >
                    <td style="" style="text-align:right; align-content: right;padding: 0.1rem !important; "> <strong>Detalle </strong> </td>
                    <td  style="padding: 0.1rem !important;" colspan="4">
                        <textarea name="consulta[det_<?php echo $lista->getId() ?>]" id="consulta_det_<?php echo $lista->getId() ?>"  name="textarea" rows="1" class="form-control" ><?php echo $detalle ?></textarea>
  </td>
                  

                </tr>
    <?php } ?>
        </tbody>
<?php } ?>
</table>


<?php foreach ($listado as $lis) { ?>
    <?php $id = $lis->getId(); ?>
    <?php $idv = $lis->getId(); ?>  
    <script type="text/javascript">
        $(document).ready(function () {
            $("#consulta_numero_<?php echo $id ?>").on('change', function () {
                var id = $("#consulta_numero_<?php echo $id ?>").val();
                var idv = <?php echo $idv ?>;
                $.get('<?php echo url_for($modulo . "/cantidad") ?>', {id: id, idv: idv}, function (response) {
                    var respuestali = response;
                    var arr = respuestali.split('|');
                    var linea = arr[0];
                    var totalResumen = arr[1];
                    var totalIva = arr[2];
                    var totalSinIva = arr[3];
                    $("#total_<?php echo $id ?>").html(linea);
                    $("#gratotal").html(totalResumen);
                    $("#graiva").html(totalIva);
                    $("#grasubtotal").html(totalSinIva);
                });


            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function () {
            $("#consulta_valor_<?php echo $id ?>").on('change', function () {
                var id = $("#consulta_valor_<?php echo $id ?>").val();
                var idv = <?php echo $idv ?>;
                $.get('<?php echo url_for($modulo . "/valor") ?>', {id: id, idv: idv}, function (response) {
                    var respuestali = response;
                    var arr = respuestali.split('|');
                    var linea = arr[0];
                    var totalResumen = arr[1];
                    var totalIva = arr[2];
                    var totalSinIva = arr[3];
                    $("#total_<?php echo $id ?>").html(linea);
                    $("#gratotal").html(totalResumen);
                    $("#graiva").html(totalIva);
                    $("#grasubtotal").html(totalSinIva);

                });


            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function () {
            $("#consulta_det_<?php echo $id ?>").on('change', function () {
                var id = $("#consulta_det_<?php echo $id ?>").val();
                var idv = <?php echo $idv ?>;
                $.get('<?php echo url_for($modulo . "/detalle") ?>', {id: id, idv: idv}, function (response) {

                });


            });
        });
    </script>

         <script type="text/javascript">
        $(document).ready(function () {
            $("#costo_<?php echo $id ?>").on('change', function () {
                var id = $("#costo_<?php echo $id ?>").val();
                var idv = <?php echo $idv ?>;
                $.get('<?php echo url_for($modulo . "/costo") ?>', {id: id, idv: idv}, function (response) {
                });
            });
        });
    </script>



    <script>
        function validate<?php echo $id ?>(evt) {
            var theEvent = evt || window.event;
            var key = theEvent.keyCode || theEvent.which;
            key = String.fromCharCode(key);
            var regex = /[0-9]|\./;
            if (!regex.test(key)) {
                theEvent.returnValue = false;
                if (theEvent.preventDefault)
                    theEvent.preventDefault();
            }
        }
    </script>


<?php } ?>