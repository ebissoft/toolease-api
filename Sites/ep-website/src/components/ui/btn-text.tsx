import React, { useState } from 'react'
import Image from 'next/image';
import arrow_red from '../../../public/icons/arrow-red.png';
import arrow_black from '../../../public/icons/arrow-black.png';

const BtnText = (props: {caption: string}) => {
	const [isHovered, setIsHovered] = useState(false);

  return (
    <div 
		className="flex items-center gap-2"
		onMouseEnter={() => setIsHovered(true)}
		onMouseLeave={() => setIsHovered(false)}
	>
			<p className={`font-normal text-sm ${isHovered ? 'text-foreground' : 'text-accent'}`}>{props.caption}</p> 
			{
				isHovered
				? <Image 
						src={arrow_black}
						alt="Arrow black"
						width={50}
						height={8}
						className='translate-x-2 transition ease duration-200'
					/>			
				: <Image 
						src={arrow_red}
						alt="Arrow red"
						width={50}
						height={8}
						className='transition ease duration-200'
					/>
			}
    </div>  )
}

export default BtnText