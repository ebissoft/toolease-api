import React from 'react';
import Image from 'next/image';
import arrow_white from '../../../public/icons/arrow-white.png';

const BtnSolid = (props: { caption: string }) => {
  return (
    <div>
      <button className="mt-16 flex items-center gap-2">
        {props.caption}
        <Image
          src={arrow_white}
          alt="Arrow White"
          width={50}
          height={8}
        />
      </button>
    </div>
  )
}

export default BtnSolid;
