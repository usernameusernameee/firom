<?php
class SampleTest {




private IopClient iopClient;
private String token;




@Before
public void init() {
iopClient = new IopClientImpl("https://api-sg.aliexpress.com", "appkey", "secret");
token = "token";
}




@Test
public void testQuery() throws Exception {
IopRequest iopRequest = new IopRequest("aliexpress.photobank.redefining.queryphotobankimagebypaths");
iopRequest.setHttpMethod(Constants.METHOD_POST);
iopRequest.addApiParameter("paths", "a.jpg");
IopResponse rsp = iopClient.execute(iopRequest, token, Protocol.TOP);
System.out.println(rsp.getBody());
}




@Test
public void testUpload() throws Exception {
IopRequest iopRequest = new IopRequest("aliexpress.image.redefining.uploadtempimage");
iopRequest.setHttpMethod(Constants.METHOD_POST);
iopRequest.addFileParameter("file_data", new FileItem("/Users/joey/a.png"));
iopRequest.addApiParameter("src_file_name", "testFile");
IopResponse rsp = iopClient.execute(iopRequest, token, Protocol.TOP);
System.out.println(rsp.getBody());
}




@Test
public void testGopTraditionalApi() throws Exception {
IopRequest iopRequest = new IopRequest("/globalopen/api/get/a");
iopRequest.setHttpMethod(Constants.METHOD_GET);
iopRequest.addApiParameter("apiId", "1");
IopResponse rsp = iopClient.execute(iopRequest, Protocol.GOP);
System.out.println(rsp.getBody());
}


@Test
public void testGopRestfulApi() throws Exception {
IopRequest iopRequest = new IopRequest("/globalopen/api/getApiDsl/{region}/{env}/{apiId}");
iopRequest.setHttpMethod(Constants.METHOD_PUT);
iopRequest.addApiParameter("region", "global");
iopRequest.addApiParameter("env", "PRE");
iopRequest.addApiParameter("apiId", "1");
IopResponse rsp = iopClient.execute(iopRequest, token, Protocol.REST_VND_2);
System.out.println(rsp);
?>