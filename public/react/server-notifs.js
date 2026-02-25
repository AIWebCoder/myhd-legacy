var app = require('express')(),
    server = require('http').createServer(app),
    io = require('socket.io').listen(server),
    ent = require('ent'),// Permet de bloquer les caractères HTML (sécurité équivalente à htmlentities en PHP)
    port       = 3001,
    phpHostApi ='http://myhd.local/',
    Request = require("request"),
    querystring = require('querystring'),
    //connectionsArray = [],
    //last_count = 0, //this variable is to check previous count value
    POLLING_INTERVAL = 3000,
    pollingTimer; 

console.log('**** Server Myhd notifications ****');
server.listen(port, () => {
   console.log('**** Server listening at port %d', port);
});


io.sockets.on('connection', function (socket) {
    console.log('SocketIO > Connected socket ' + socket.id);
    //console.log(socket.handshake.query);

    id_user=socket.handshake.query['ID'];

    //console.log('Number of connections:' + connectionsArray.length);

    if(id_user>0){
          //if (!connectionsArray.length) {

            setInterval(function () {
                console.log('synchronisation --> '+id_user);
                getLastNotifications(socket,id_user);
              }, POLLING_INTERVAL);
           
            //}
    }
    
    console.log('Un client est connecté ! : '+id_user);
	
    socket.on('notifications', function(user) {
        //console.log(user);
        var idUser=user.id;
        if(idUser>0){
            getLastNotifications(socket,idUser);
            //pollingLoop(socket,idUser);
        }else{
            console.log('Aucun utilisateur ne correspond');
        }	
    });

});

var getLastNotifications = function(socket,idUser){
    Request.post({url:'http://myhd.local/chat_emit', form: {ID:idUser}}, function(err,httpResponse,body){ 
            	if(err) {
                    return console.log(err);
                }
                const data = JSON.parse(body);
                socket.emit('notifications',data);
    });
};
server.listen(port);