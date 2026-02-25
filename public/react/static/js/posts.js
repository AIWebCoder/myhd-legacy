//console.log('This is the tuto react...');

class LikeButton extends React.Component{

		state={
				likes : this.props.likes || 0,
				isLiked : this.props.isLiked || false
		};

	handleClick = () => {
		//console.log(this);
		const isLiked=this.state.isLiked;
		const likes=this.state.likes + (isLiked ? -1 : 1);
		
		this.setState({likes, isLiked : !isLiked });
	}
	render(){
		
		return (<button className="btn btn-link" onClick={this.handleClick}>
		{this.state.likes} <i className={this.state.isLiked ? "fas fa-thumbs-up":"far fa-thumbs-up"}></i> {this.state.isLiked ? "Je n'aime plus !" : "j'aime !"}
		</button>);
		
		/*return React.createElement(
		"button",
		{className:"btn btn-link",onClick: ()=> this.handleClick()},
		this.state.likes,
		" ",
		React.createElement("i",{className: this.state.isLiked ? "fas fa-thumbs-up":"far fa-thumbs-up"}),
		" ",
		this.state.isLiked ? "Je n'aime plus !" : "j'aime !"
		);*/
	}
}

document.querySelectorAll('span.react-like').forEach(function(span){
	const likes=+span.dataset.likes;
	const isLiked=+span.dataset.isLiked === 1;
	
	ReactDOM.render(<LikeButton likes={likes} isLiked={isLiked} />,span);
});