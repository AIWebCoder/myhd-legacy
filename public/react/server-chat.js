var app = require('express')(),
    server = require('http').createServer(app),
    io = require('socket.io').listen(server),
    ent = require('ent'),// Permet de bloquer les caractères HTML (sécurité équivalente à htmlentities en PHP)
    port       = 3001; 

console.log('*****Server Myhd chat***');

server.listen(port, () => {
   console.log('Server listening at port %d', port);
});    


io.sockets.on('connection', function (socket, pseudo) {
	
	console.log('SocketIO > Connected socket ' + socket.id);

	console.log('Un client est connecté !');
	
	var me = false;
    socket.on('login', function(user){
        connection.query('SELECT * FROM users WHERE id = ?', [user.id], function (err, rows, fields) {
            if(err){
                socket.emit('error', err.code);
            }else if(rows.length === 1 && rows[0].token === user.token) {
                me = {
                    username: rows[0].username,
                    id: rows[0].id,
                    avatar: "http://myhd.local/ressources_myhd/assets/admin/layout/img/avatar1.jpg"
                };
                socket.emit('logged');
                users[me.id] = me;
                io.sockets.emit('newusr', me);
                getLastComments();
            } else {
                io.sockets.emit('error', 'Aucun utilisateur ne correspond');
            }
        })
    });
    
    socket.on('newmsg', function(message){
        if(message.message === '' || me.id === undefined) {
            socket.emit('error', 'Vous ne pouvez pas envoyer un message vide')
        } else if (me.id === undefined){
            socket.emit('error', 'Vous devez être identifié pour envoyer un message')
        } else {
            message.user = me;
            message.created_at = Date.now();
            connection.query('INSERT INTO messages SET user_id = ?, message = ?, created_at = ?', [
                message.user.id,
                message.message,
                new Date(message.created_at)
            ], function (err) {
                if(err){
                    socket.emit('error', err.code)
                } else {
                    io.sockets.emit('newmsg', message)
                }
            })
        }
    });
    
    var getLastComments = function(){
        connection.query('' +
            'SELECT users.id as user_id, users.username, users.email, messages.message, UNIX_TIMESTAMP(messages.created_at) as created_at ' +
            'FROM messages ' +
            'LEFT JOIN users ON users.id = messages.user_id ' +
            'ORDER BY messages.created_at DESC ' +
            'LIMIT 10', function(err, rows){
            if(err){
                socket.emit('error', err.code);
            } else {
                var messages = [];
                rows.reverse(); // On veut les plus vieux en premier
                for(k in rows){
                    var row = rows[k];
                    var message = {
                        message: row.message,
                        created_at: row.created_at * 1000,
                        user: {
                            id: row.user_id,
                            username: row.username,
                            avatar: "https://gravatar.com/avatar/" + crypto.createHash('md5').update(row.email).digest('hex') + '?s=50'
                        }
                    };
                    messages.push(message)
                }
                socket.emit('newmsg', messages)
            }
        })
    };
	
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