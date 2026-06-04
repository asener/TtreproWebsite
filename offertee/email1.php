<?php 
use Magento\Framework\App\Bootstrap;
//require __DIR__ . '../app/bootstrap.php';
require "/www/wwwroot/ttrepro.nl/app/bootstrap.php";
 
$params = $_SERVER;
 
$bootstrap = Bootstrap::create(BP, $params);
$objectManager = $bootstrap->getObjectManager();
$resource =  $objectManager->get('Magento\Framework\App\ResourceConnection');
$connection = $resource->getConnection();



$html = '<div dir="ltr" lang="nl" style="background-color:#fafafa">
  <table width="100%" cellspacing="0" cellpadding="0" role="none" style="border-collapse:collapse;border-spacing:0px;padding:0;Margin:0;width:100%;height:100%;background-repeat:repeat;background-position:center top;background-color:#fafafa">
    <tbody>
      <tr>
        <td valign="top" style="padding:0;Margin:0">
          
          <table cellpadding="0" cellspacing="0" align="center" role="none" style="border-collapse:collapse;border-spacing:0px;table-layout:fixed!important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top">
            <tbody>
              <tr>
                <td align="center" style="padding:0;Margin:0">
                  <table bgcolor="#ffffff" align="center" cellpadding="0" cellspacing="0" role="none" style="border-collapse:collapse;border-spacing:0px;background-color:transparent;width:600px">
                    <tbody>
                      <tr>
                        <td align="left" style="padding:15px;Margin:0">
                          <table cellpadding="0" cellspacing="0" width="100%" role="none" style="border-collapse:collapse;border-spacing:0px">
                            <tbody>
                              <tr>
                                <td valign="top" align="center" style="padding:0;Margin:0;width:570px">
                                  <table cellpadding="0" cellspacing="0" width="100%" role="presentation" style="border-collapse:collapse;border-spacing:0px">
                                    <tbody>
                                      <tr>
                                        <td align="center" style="padding:0;Margin:0;padding-bottom:10px;font-size:0px">
                                          <a href="https://ttrepro.nl" style="text-decoration:underline;color:#666666;font-size:14px" target="_blank">
                                            <img src="https://ttrepro.nl/pub/media/email_icon/logo.png" alt="Logo" style="display:block;border:0;outline:none;text-decoration:none" width="215" title="Logo" class="CToWUd" data-bit="iit">
                                          </a>
                                        </td>
                                      </tr>
                                    </tbody>
                                  </table>
                                </td>
                              </tr>
                            </tbody>
                          </table>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </td>
              </tr>
            </tbody>
          </table>
          <table cellpadding="0" cellspacing="0" align="center" role="none" style="border-collapse:collapse;border-spacing:0px;table-layout:fixed!important;width:100%">
            <tbody>
              <tr>
                <td align="center" bgcolor="#fce5cd" style="padding:0;Margin:0;background-color:#fce5cd">
                  <table bgcolor="#ffffff" align="center" cellpadding="0" cellspacing="0" role="none" style="border-collapse:collapse;border-spacing:0px;background-color:#ffffff;width:600px">
                    <tbody>
                      <tr>
                        <td align="left" bgcolor="#fce5cd" style="padding:0;Margin:0;padding-top:15px;padding-left:20px;padding-right:20px;background-color:#fce5cd">
                          <table cellpadding="0" cellspacing="0" width="100%" role="none" style="border-collapse:collapse;border-spacing:0px">
                            <tbody>
                              <tr>
                                <td align="center" valign="top" style="padding:0;Margin:0;width:560px">
                                  <table cellpadding="0" cellspacing="0" width="100%" role="presentation" style="border-collapse:collapse;border-spacing:0px">
                                    <tbody>
                                      <tr>
                                        <td align="center" style="padding:0;Margin:0;padding-top:10px;padding-bottom:10px;font-size:0px">
                                          <img src="https://ttrepro.nl/pub/media/email_icon/task_completed.png" alt="" style="display:block;border:0;outline:none;text-decoration:none" width="100" class="CToWUd" data-bit="iit">
                                        </td>
                                      </tr>
                                      <tr>
                                        <td style="padding:0;Margin:0;padding-bottom:10px">
                                          <p style="Margin:0;font-family:lato,\'helvetica neue\',helvetica,arial,sans-serif;line-height:34px;color:#214b0b;font-size:17px;text-align:justify">
                                            <strong>Beste {customer_name},</strong>
                                          </p>
                                          <p style="Margin:0;font-family:lato,\'helvetica neue\',helvetica,arial,sans-serif;line-height:34px;color:#000000;font-size:17px;text-align:justify">We hebben uw verzoek ontvangen en sturen u zo snel mogelijk een aanbieding.</p>
                                        </td>
                                      </tr>
                                    </tbody>
                                  </table>
                                </td>
                              </tr>
                            </tbody>
                          </table>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </td>
              </tr>
            </tbody>
          </table>
          <table cellpadding="0" cellspacing="0" align="center" role="none" style="border-collapse:collapse;border-spacing:0px;table-layout:fixed!important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top">
            <tbody>
              <tr>
                <td align="center" style="padding:0;Margin:0">
                  <table align="center" cellpadding="0" cellspacing="0" style="border-collapse:collapse;border-spacing:0px;background-color:transparent;width:600px" role="none">
                    <tbody>
                      <tr>
                        <td align="left" style="Margin:0;padding-bottom:5px;padding-left:20px;padding-right:20px;padding-top:40px">
                          <table cellpadding="0" cellspacing="0" width="100%" role="none" style="border-collapse:collapse;border-spacing:0px">
                            <tbody>
                              <tr>
                                <td align="left" style="padding:0;Margin:0;width:560px">
                                  <table cellpadding="0" cellspacing="0" width="100%" role="presentation" style="border-collapse:collapse;border-spacing:0px">
                                    <tbody>
                                      <tr>
                                        <td align="center" style="padding:0;Margin:0;padding-bottom:35px">
                                          <p style="Margin:0;font-family:lato,\'helvetica neue\',helvetica,arial,sans-serif;line-height:18px;color:#333333;font-size:12px">
                                            <strong>Vlaggenactie B.V.</strong>
                                          </p>
                                          <p style="Margin:0;font-family:lato, \'helvetica neue\',helvetica,arial,sans-serif;line-height:18px;color:#333333;font-size:12px">&nbsp;XXXX XXX XX XXXX <br> &nbsp;Buiten en binnen, visueel het sterkst, bij&nbsp; <a style="text-decoration:underline;color:#214b0b;font-size:12px;font-family:lato,\'helvetica neue\',helvetica,arial,sans-serif" href="https://ttrepro.nl" target="_blank">ttrepro.nl</a> ! </p>
                                          <p style="Margin:0;font-family:arial,\'helvetica neue\',helvetica,sans-serif;line-height:18px;color:#333333;font-size:12px">
                                            <a style="text-decoration:underline;color:#214b0b;font-size:12px;font-family:lato,\'helvetica neue\',helvetica,arial,sans-serif" href="tel:0699999999" target="_blank">XXXXXXX</a>
                                          </p>
                                          <p style="Margin:0;font-family:arial,\'helvetica neue\',helvetica,sans-serif;line-height:18px;color:#333333;font-size:12px">
                                            <a style="text-decoration:underline;color:#214b0b;font-size:12px;font-family:lato,\'helvetica neue\',helvetica,arial,sans-serif" href="mailto:info@ttrepro.nl" target="_blank">info@ttrepro.nl</a>
                                          </p>
                                        </td>
                                      </tr>
                                    </tbody>
                                  </table>
                                </td>
                              </tr>
                            </tbody>
                          </table>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </td>
              </tr>
            </tbody>
          </table>
          
        </td>
      </tr>
    </tbody>
  </table>
  <div class="yj6qo"></div>
  <div class="adL"></div>
</div>';

echo $html;
?>