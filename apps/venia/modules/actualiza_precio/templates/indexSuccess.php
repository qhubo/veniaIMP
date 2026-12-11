<?php $modulo = $sf_params->get('module'); ?>
<script src='/assets/global/plugins/jquery.min.js'></script>
<?php $muestrabusqueda = sfContext::getInstance()->getUser()->getAttribute('muestrabusqueda', null, 'busqueda'); ?>
<?php $linea = unserialize(sfContext::getInstance()->getUser()->getAttribute('carga', null, 'busqueda')); ?>
<div class="kt-portlet kt-portlet--responsive-mobile">
    <div class="kt-portlet__head">
        <div class="kt-portlet__head-label">
            <span class="kt-portlet__head-icon">
                <i class="flaticon-clipboard  kt-font-success"></i>
            </span>
            <h3 class="kt-portlet__head-title kt-font-info">
                Actualización de Precios y Costos <small>   puedes filtrar tu busqueda  <strong>  </strong>    </small>
            </h3>
        </div>
        <div class="kt-portlet__head-toolbar">
          </div>
    </div>
    <div class="kt-portlet__body">

        <form action="<?php echo url_for('actualiza_precio/index') ?>" method="GET">
    <div class="row">
            <div class="col-lg-1"> </div>
            <div class="col-lg-2"> Tipo de Actualización </div>
        <div class="col-lg-3">
            <select  onchange="this.form.submit()" class="form-control" name="em" id="em">
                <option <?php if ($em == 1) { ?> selected="selected" <?php } ?> value="1" >Precio</option>
                <option value="2"  <?php if ($em == 2) { ?> selected="selected" <?php } ?> >Costos</option>
                <?php foreach($precios as $preci) { ?>
                <option value="LP<?php echo $preci->getId(); ?>"  <?php if ($em == "LP".$preci->getId()) { ?> selected="selected" <?php } ?> >LP - <?php echo $preci->getNombre(); ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
</form>
        
   
     <?php echo $form->renderFormTag(url_for($modulo . '/index'), array('class' => 'form-horizontal"')) ?>
<?php echo $form->renderHiddenFields() ?>
        <div class="row" style="padding-top:3px">
            <div class="col-lg-1"> </div>        
            <label class="col-lg-2 control-label right "><?php echo TipoAparatoQuery::tipo(); ?>  </label>
            <div class="col-lg-3 <?php if ($form['tipo']->hasError()) echo "has-error" ?>">
                <?php echo $form['tipo'] ?>           
                <span class="help-block form-error"> 
                    <?php echo $form['tipo']->renderError() ?>  
                </span>
            </div>
            <?php if ($muestrabusqueda) { ?>
                <div class="col-lg-3">
                    <font color="#9eacb4" size="2px">   No Productos Total&nbsp;&nbsp;<strong> <?php echo $total ?> </strong> </font>
                </div>
            <?php } ?>
            <div class="col-lg-1"></div> 
            <div class="col-lg-2">
                      <a href="<?php echo url_for("carga/index?tipo=precio") ?>" class="btn btn-success btn-block btn-sm" data-toggle="modal" data-target="#ajaxmodal"> <li class="fa fa-cloud-download"></li> Importar archivo   </a>
               </div>
        </div>
        
        
            <div class="row" style="padding-top:3px">
            <div class="col-lg-1"> </div>        
            <label class="col-lg-2 control-label right "><?php echo TipoAparatoQuery::marca(); ?>  </label>
            <div class="col-lg-3 <?php if ($form['marca']->hasError()) echo "has-error" ?>">
                <?php echo $form['marca'] ?>           
                <span class="help-block form-error"> 
                    <?php echo $form['marca']->renderError() ?>  
                </span>
            </div>
 
                <div class="col-lg-3">
                               <?php if ($muestrabusqueda) { ?>
                    <font color="#9eacb4" size="2px">   No Productos Busqueda&nbsp;&nbsp;<strong> <?php echo $totalB ?></strong> </font>
            <?php } ?>
                </div>
     
            
             
            </div>
    
        <div class="row" style="padding-top:3px">
            <div class="col-lg-1"> </div>        
            <label class="col-lg-2 control-label right ">Producto </label>
            <div class="col-lg-3 <?php if ($form['nombrebuscar']->hasError()) echo "has-error" ?>">
                <?php echo $form['nombrebuscar'] ?>           
                <span class="help-block form-error"> 
                    <?php echo $form['nombrebuscar']->renderError() ?>  
                </span>
            </div>
 
                <div class="col-lg-3">
                               <?php if ($muestrabusqueda) { ?>
                    <font color="#9eacb4" size="2px">   No Productos Busqueda&nbsp;&nbsp;<strong> <?php echo $totalB ?></strong> </font>
            <?php } ?>
                </div>
     
            
                  <div class="col-lg-2">
                <button class="btn btn-warning " type="submit">
                    <i class="fa fa-search "></i>
                    Buscar
                </button>
            </div>
        </div>
   
        <?php echo '</form>'; ?>
    </div>
</div>


<?php include_partial('actualiza_precio/detalle', array('em'=>$em, 'modulo'=>$modulo,  'forma'=>$forma, 'bodega'=>$bodega, 'muestrabusqueda' => $muestrabusqueda, 'bodegaId' => $bodegaId, 'linea' => $linea, 'productos' => $productos)) ?>



<script>
    $(document).ready(function () {
        $("#consulta_tipo").on('change', function () {
            //    alert('cambio');
            $("#consulta_marca").empty();
            $("#consulta_producto_id").empty();
            $.getJSON('<?php echo url_for("soporte/tipoMarca") ?>?id=' + $("#consulta_tipo").val(), function (data) {
                console.log(JSON.stringify(data));
                $.each(data, function (k, v) {
                    $("#consulta_marca").append("<option value=\"" + k + "\">" + v + "</option>");
                }).removeAttr("disabled");
            });
                   $.getJSON('<?php echo url_for("soporte/tipoMarcaModelo") ?>?id=' + $("#consulta_tipo").val(), function (data) {
                   $("#consulta_modelo").empty();
                $.each(data, function (k, v) {
                   $("#consulta_modelo").append("<option value=\"" + k + "\">" + v + "</option>");
                }).removeAttr("disabled");
            });
        });
    });
</script>



<script>
    $(document).ready(function () {
        $("#consulta_marca").on('change', function () {
            //    alert('cambio');
            $("#consulta_modelo").empty();
            $("#consulta_producto_id").empty();
            $.getJSON('<?php echo url_for("soporte/marcaModelo") ?>?id=' + $("#consulta_marca").val(), function (data) {
                console.log(JSON.stringify(data));
                $.each(data, function (k, v) {
                    $("#consulta_modelo").append("<option value=\"" + k + "\">" + v + "</option>");
                }).removeAttr("disabled");
            });
       
        });
    });
</script>

<?php foreach ($productos as $lis) { ?>
    <?php $id = $lis->getId(); ?>
    <script type="text/javascript">
        $(document).ready(function () {
            $("#registro_numero_<?php echo $id ?>").on('change', function () {
                var id = $("#registro_numero_<?php echo $id ?>").val();
                var antes = $("#res_<?php echo $id ?>").val();
                var valor = $("#res_total").val();
                var estado = $("#estado").val();
                var resultado = parseInt(valor) - parseInt(antes) + parseInt(id);
                $("#res_total").val(resultado);
                $("#res_<?php echo $id ?>").val(id);
                var idv = <?php echo $id ?>;
                $.get('<?php echo url_for("actualiza_precio/cantidad") ?>', {id: id, idv: idv}, function (response) {
                    $("#total_<?php echo $id ?>").html(response);
                });
                if (estado == 0) {
                    if (resultado > 0) {
                        $('#procesar').show();
                        $("#estado").val(1);
                    }
                }
                if (estado == 1) {
                    if (resultado == 0) {
                        $('#procesar').hide();
                        $("#estado").val(0);

                    }
                }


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


<div class="modal fade" id="ajaxmodal" tabindex="-1"  data-toggle="modal" data-target="#responsivemodal"
     role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="width: 700px">
        <div class="modal-content" style=" width: 700px">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" class="ti-close"></span></button>
                <h4 class="modal-title" id="myModalLabel6">Carga Archivo</h4>
            </div>
        </div>
    </div>
</div>
<script src="/assets/global/plugins/jquery.min.js" type="text/javascript"></script>
<script src="/assets/global/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>