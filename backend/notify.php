<?php
function sendFCM($token,$title,$body){
 $data=[
  "to"=>$token,
  "notification"=>[
   "title"=>$title,
   "body"=>$body
  ]
 ];
 $ch=curl_init("https://fcm.googleapis.com/fcm/send");
 curl_setopt($ch,CURLOPT_HTTPHEADER,[
  "Authorization: key=ใส่_FIREBASE_SERVER_KEY_ตรงนี้",
  "Content-Type: application/json"
 ]);
 curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
 curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($data));
 curl_exec($ch);
}