var app = require('express')(),
    server = require('http').createServer(app),
    io = require('socket.io').listen(server),
    ent = require('ent'),// Permet de bloquer les caractères HTML (sécurité équivalente à htmlentities en PHP)
    port       = 3001; 

console.log('*****Server Myhd chat***');

var Request = require("request");

Request.get("http://myhd.local/get_app_configs", (error, response, body) => {
    if(error) {
        return console.log(error);
    }
    console.log(JSON.stringify(body));
});

server.listen(port, () => {
   console.log('Server listening at port %d', port);
});    


io.sockets.on('connection', function (socket, pseudo) {
	
	console.log('SocketIO > Connected socket ' + socket.id);
	
	console.log('Un client est connecté !');
    // Dès qu'on nous donne un pseudo, on le stocke en variable de session et on informe les autres personnes
    socket.on('nouveau_client', function(pseudo) {
        pseudo = ent.encode(pseudo);
        socket.pseudo = pseudo;
        socket.broadcast.emit('nouveau_client', pseudo);
    });

    // Dès qu'on reçoit un message, on récupère le pseudo de son auteur et on le transmet aux autres personnes
    socket.on('message', function (message) {
        message = ent.encode(message);
        socket.broadcast.emit('message', {pseudo: socket.pseudo, message: message});
    });
    
    //Reçoi les données from ElephantIO php
    socket.on("new_order", function (data) {
        console.log('ElephantIO php new_order > ' + JSON.stringify(data));
        io.emit("new_order",data);
    });
    
});

server.listen(port);